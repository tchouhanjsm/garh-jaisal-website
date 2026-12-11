# Project micro-agents

Use one named agent for a focused check. Use separate agents in parallel when they can independently verify different parts of a larger change. Give each agent the one question, relevant paths and expected evidence. The lead runs shared checks once and reports a single result.

| Agent | Give it |
| --- | --- |
| `guest_path` | One booking or enquiry journey, the preview address, and the expected destination |
| `fact_check` | One disputed business fact or external link and any owner evidence |
| `patch_check` | One patch or failing check with the files or test name |
| `journal_brief` | One traveller question and the intended reader |

Example: “Use `guest_path` to check that View room rates reaches the rates section on mobile.” The agents live in `.codex/agents/` and are available to Codex sessions that load this project. Their scope and short reports limit repeated work. Each agent still uses tokens, so a small change may cost less with one agent. [Codex subagent documentation](https://learn.chatgpt.com/docs/agent-configuration/subagents)
