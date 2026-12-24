
## Git workflow and knowledge transfer to Profesors Specter Lite

Use one primary checkout. Before work inspect the current branch, remotes, staged and unstaged changes, and untracked files. Preserve user work and fetch the latest GitHub refs. If authentication fails, report it and avoid assuming a branch is current. Reuse the task branch or create a descriptive feature/, fix/ or chore/ branch. Use worktrees only for genuinely concurrent work. Keep disposable test data separate. Never copy the whole project for a checkpoint.

Review the diff and run relevant tests before each meaningful commit. Stage explicit paths. Exclude secrets, credentials, local configuration, model weights, databases, full ROMs, saves and backups. Back up game data and metadata outside Git, verify hashes and BPS round trips. Protect production, live services and original saves. Never force push, discard user work, merge into main, or deploy without explicit approval. Recover unique work on branches before proposing duplicate cleanup. Wait for approval of the list before deleting any existing folder.

Run `profesors-memory install` once in each trusted primary checkout and `profesors-memory search "topic"` before development. Include a blank line followed by all five single-line Git trailers in every meaningful commit. Use sanitized text and no private data.

- `What:` feature or fix. The hook records affected paths automatically.
- `Why:` problem and rationale.
- `How:` implementation and architecture.
- `Testing:` evidence, failures and remaining work.
- `Lessons:` pitfalls, failed attempts and successful approaches.

The local post-commit hook indexes reviewed trailers by repository and SHA. Use `profesors-memory sync HEAD` if missed. Check the branch, SHA, changed paths and GitHub link. Treat branch entries as experimental unless explicit production approval is independently recorded. Never infer deployment from a push or merge. Do not give an agent secret values, raw environment dumps or credentials.

Push the reviewed development branch to its confirmed GitHub repository with a normal non-forced push. Verify the remote SHA and run `profesors-memory verify`. Report branch, commit, GitHub link, tests and gaps. Work is incomplete until tested, committed, pushed and documented for Profesors Specter Lite. If blocked, retain local work and report the missing step.
