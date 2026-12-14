#!/usr/bin/env node
'use strict';
// Route snapshot: hashes the rendered HTML of every public route so a content change can prove existing pages are unchanged.
// Compare ordinary packs to the base branch. For a PR changing shared templates
// and content together, generate a reviewable fixture with --update and verify it
// with --exact, including newly published and retired routes.
// Usage: node scripts/studio/route-snapshot.js [--update | --exact | --against ref] [--allow route1,route2]
const fs = require('node:fs');
const path = require('node:path');
const crypto = require('node:crypto');
const http = require('node:http');
const { spawn } = require('node:child_process');

const ROOT = path.resolve(__dirname, '../..');
const FIXTURE = path.join(ROOT, 'tests/fixtures/route-snapshot.json');

function get(port, route) {
  return new Promise(resolve => {
    http.get({ host: '127.0.0.1', port, path: route, headers: { Host: '127.0.0.1:' + port } }, res => {
      const chunks = [];
      res.on('data', c => chunks.push(c));
      res.on('end', () => resolve({ status: res.statusCode, body: Buffer.concat(chunks).toString('utf8') }));
    }).on('error', () => resolve({ status: 0, body: '' }));
  });
}
// Responsive candidate lists are an image-delivery optimisation, not a page-content
// change. Ignore only srcset/sizes (and preload equivalents); keep src, alt,
// dimensions, links, captions and all other markup in the route fingerprint.
const normalise = html => html
  .replace(/\s+(?:srcset|sizes|imagesrcset|imagesizes)\s*=\s*("[^"]*"|'[^']*')/gi, '')
  .replace(/name="csrf[^"]*" value="[^"]*"/g, '')
  .replace(/\b[a-f0-9]{32,64}\b/g, 'HASH')
  .replace(/\?v=\d+/g, '');

function routes(root = ROOT) {
  const sitemap = fs.readFileSync(path.join(root, 'sitemap.xml'), 'utf8');
  const set = new Set(['/']);
  for (const m of sitemap.matchAll(/<loc>([^<]+)<\/loc>/g)) { try { set.add(new URL(m[1]).pathname); } catch (_) {} }
  return [...set].sort();
}

async function snapshot(root = ROOT, includeBodies = false) {
  const port = 45000 + (process.pid % 10000);
  const php = spawn('php', ['-S', '127.0.0.1:' + port, '-t', root], { stdio: 'ignore' });
  try {
    for (let i = 0; i < 50; i++) { if ((await get(port, '/')).status) break; await new Promise(r => setTimeout(r, 100)); }
    const out = {};
    for (const route of routes(root)) {
      const r = await get(port, route);
      const html = normalise(r.body);
      out[route] = { status: r.status, sha256: crypto.createHash('sha256').update(html).digest('hex'), ...(includeBodies ? { html } : {}) };
    }
    return out;
  } finally { php.kill(); }
}

module.exports = { snapshot, routes, normalise };

if (require.main === module) {
  (async () => {
    const args = process.argv.slice(2);
    const debugDiff = args.includes('--debug-diff');
    const current = await snapshot(ROOT, debugDiff);
    const allowIndex = args.indexOf('--allow');
    const allow = new Set(allowIndex === -1 ? [] : (args[allowIndex + 1] || '').split(',').filter(Boolean));
    if (args.includes('--against')) {
      // Compare this checkout with a git ref (for example origin/main): no stored fixture to go stale.
      const ref = args[args.indexOf('--against') + 1];
      const os = require('node:os');
      const { execSync } = require('node:child_process');
      const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'gj-base-'));
      try {
        execSync('git archive ' + JSON.stringify(ref) + ' | tar -x -C ' + JSON.stringify(dir), { cwd: ROOT, stdio: 'pipe', shell: '/bin/bash' });
        const base = await snapshot(dir, debugDiff);
        const problems = Object.keys(base).filter(r => (!current[r] || current[r].status !== base[r].status || current[r].sha256 !== base[r].sha256) && !allow.has(r));
        if (problems.length) {
          console.error('Existing routes changed versus ' + ref + ':\n  ' + problems.join('\n  '));
          if (debugDiff) {
            for (const route of problems) {
              const before = base[route] ? base[route].html : '';
              const after = current[route] ? current[route].html : '';
              let offset = 0;
              while (offset < before.length && offset < after.length && before[offset] === after[offset]) offset++;
              console.error('--- ' + route + ' first difference at byte ' + offset);
              console.error('BASE: ' + before.slice(Math.max(0, offset - 180), offset + 420));
              console.error('HEAD: ' + after.slice(Math.max(0, offset - 180), offset + 420));
            }
          }
          process.exit(1);
        }
        const added = Object.keys(current).filter(r => !base[r]);
        console.log('Existing ' + Object.keys(base).length + ' routes unchanged versus ' + ref + (added.length ? '; new routes: ' + added.join(', ') : '') + '.');
      } finally { fs.rmSync(dir, { recursive: true, force: true }); }
      return;
    }
    if (args.includes('--update')) { fs.writeFileSync(FIXTURE, JSON.stringify(current, null, 2) + '\n'); console.log('Snapshot written for ' + Object.keys(current).length + ' routes.'); return; }
    const base = JSON.parse(fs.readFileSync(FIXTURE, 'utf8'));
    const problems = [];
    for (const [route, v] of Object.entries(base)) {
      const now = current[route];
      if (!now) problems.push('missing route ' + route);
      else if ((now.status !== v.status || now.sha256 !== v.sha256) && !allow.has(route)) problems.push('changed ' + route + ' (' + v.status + ' -> ' + now.status + ')');
    }
    const added = Object.keys(current).filter(r => !base[r]);
    if (args.includes('--exact')) {
      problems.push(...added.map(route => 'unexpected route ' + route));
      for (const [route, result] of Object.entries(current)) {
        if (result.status !== 200) problems.push('expected HTTP 200 for ' + route + ', got ' + result.status);
      }
    }
    if (problems.length) { console.error('Route snapshot differs:\n  ' + problems.join('\n  ')); process.exit(1); }
    console.log('Route snapshot matches for ' + Object.keys(base).length + ' routes' + (added.length ? '; new routes: ' + added.join(', ') : '') + '.');
  })();
}
