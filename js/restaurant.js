(function () {
  'use strict';

  const booklet = document.querySelector('[data-menu-booklet]');
  if (booklet) {
    const pages = Array.from(booklet.querySelectorAll('[data-menu-page]'));
    const tabs = Array.from(booklet.querySelectorAll('[data-menu-tab]'));
    const pageTurns = Array.from(booklet.querySelectorAll('[data-menu-turn]'));
    const footer = booklet.querySelector('[data-menu-footer]');
    const status = booklet.querySelector('[data-menu-page-status]');
    const viewAll = booklet.querySelector('[data-menu-all]');
    const search = booklet.querySelector('[data-menu-search]');
    const dietFilter = booklet.querySelector('[data-menu-diet-filter]');
    const clear = booklet.querySelector('[data-menu-clear]');
    const groups = Array.from(booklet.querySelectorAll('[data-menu-group]'));
    const dishes = groups.flatMap(group => Array.from(group.querySelectorAll('[data-menu-dish]'), row => ({
      row,
      text: [row.dataset.menuDish, row.dataset.menuDescription, group.dataset.menuGroup].join(' ').toLowerCase(),
      diet: (row.dataset.menuDiet || '').toLowerCase()
    })));
    let activePage = 0;
    let showAll = false;
    let filterPage = null;

    Array.from(dietFilter.options).forEach(option => {
      if (option.value && !dishes.some(dish => dish.diet === option.value)) option.remove();
    });
    dietFilter.closest('[data-menu-diet-controls]').hidden = dietFilter.options.length === 1;

    function resetFilters() {
      search.value = '';
      dietFilter.value = '';
      filterPage = null;
    }

    function showMenu(pageIndex, all, animate) {
      const direction = pageIndex < activePage ? 1 : -1;
      const page = pages[pageIndex];
      activePage = pageIndex;
      showAll = all;
      const words = search.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
      const diet = dietFilter.value;
      const filtering = words.length > 0 || diet !== '';
      clear.hidden = !filtering;
      let matchCount = 0;
      dishes.forEach(({ row, text, diet: dishDiet }) => {
        const inScope = filterPage === null || pages[filterPage].contains(row);
        row.hidden = !inScope || (diet !== '' && dishDiet !== diet) || !words.every(word => {
          if (['vegetarian', 'non-vegetarian', 'vegan'].includes(word)) return dishDiet === word;
          return text.includes(word);
        });
        if (!row.hidden) matchCount += 1;
      });
      groups.forEach(group => {
        group.hidden = filtering && !group.querySelector('[data-menu-dish]:not([hidden])');
      });
      const expanded = all || filtering;
      pages.forEach((item, index) => {
        item.hidden = filtering ? !item.querySelector('[data-menu-group]:not([hidden])') : !all && index !== pageIndex;
        item.classList.remove('is-turning');
        if ((!expanded && index === pageIndex) || (filtering && index === filterPage)) tabs[index].setAttribute('aria-current', 'location');
        else tabs[index].removeAttribute('aria-current');
      });
      if (animate && !expanded) {
        page.style.setProperty('--page-turn-angle', (direction * 8) + 'deg');
        page.classList.add('is-turning');
      }
      footer.hidden = expanded;
      pageTurns.forEach(button => {
        const target = pageIndex + Number(button.dataset.menuTurn);
        button.hidden = expanded;
        button.disabled = target < 0 || target >= pages.length;
      });
      viewAll.textContent = all && !filtering ? 'Back to booklet' : 'View all dishes';
      if (filtering) {
        status.textContent = matchCount === 0 ? 'No dishes found' : matchCount + (matchCount === 1 ? ' dish found' : ' dishes found');
      } else {
        status.textContent = all ? 'All dishes' : 'Page ' + (pageIndex + 1) + ' of ' + pages.length + ' · ' + page.dataset.menuPageLabel;
      }
    }

    function restoreMenu() {
      const hash = window.location.hash;
      const pageIndex = pages.findIndex(page => '#' + page.id === hash);
      if (pageIndex < 0 && !['#all-dishes', '#full-menu', '#menu', ''].includes(hash)) return;
      resetFilters();
      if (pageIndex >= 0) showMenu(pageIndex, false, false);
      else if (hash === '#all-dishes') showMenu(activePage, true, false);
      else showMenu(0, false, false);
    }

    function openPage(pageIndex) {
      const filtering = search.value.trim() !== '' || dietFilter.value !== '';
      filterPage = filtering ? pageIndex : null;
      showMenu(pageIndex, false, showAll || pageIndex !== activePage);
      window.history.replaceState(null, '', '#' + pages[pageIndex].id);
    }

    search.closest('[data-menu-search-wrap]').hidden = false;
    search.addEventListener('input', () => {
      if (!search.value.trim() && !dietFilter.value) filterPage = null;
      showMenu(activePage, showAll, false);
    });
    dietFilter.addEventListener('change', () => {
      filterPage = null;
      showMenu(activePage, showAll, false);
    });
    clear.addEventListener('click', () => {
      resetFilters();
      showMenu(activePage, showAll, false);
      search.focus();
    });
    booklet.classList.add('is-enhanced');
    booklet.querySelector('.restaurant-booklet-controls').hidden = false;
    showMenu(0, false, false);
    restoreMenu();

    tabs.forEach((tab, index) => {
      tab.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        openPage(index);
      });
    });
    pageTurns.forEach(button => {
      button.addEventListener('click', () => {
        openPage(activePage + Number(button.dataset.menuTurn));
        if (footer.contains(button)) {
          pages[activePage].querySelector('h3').focus({ preventScroll: true });
          pages[activePage].scrollIntoView({ block: 'start' });
        } else if (button.disabled) {
          tabs[activePage].focus();
        }
      });
    });
    viewAll.addEventListener('click', () => {
      const wasFiltering = search.value.trim() !== '' || dietFilter.value !== '';
      resetFilters();
      showMenu(activePage, wasFiltering || !showAll, false);
      window.history.replaceState(null, '', showAll ? '#all-dishes' : '#' + pages[activePage].id);
    });
    booklet.querySelector('[data-menu-print]').addEventListener('click', () => window.print());
    window.addEventListener('hashchange', restoreMenu);
  }

  var form = document.querySelector('.restaurant-form');
  if (form) {
    var dateField = form.querySelector('#date');
    var submit = form.querySelector('button[type="submit"]');
    if (dateField && !dateField.min) dateField.min = new Date().toISOString().slice(0, 10);
    form.addEventListener('submit', function () {
      if (submit) {
        submit.disabled = true;
        submit.textContent = 'Sending…';
      }
    });
  }
})();
