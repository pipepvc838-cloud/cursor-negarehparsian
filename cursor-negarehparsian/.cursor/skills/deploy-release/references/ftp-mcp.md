# FTP via negareh-ops (load on demand)

1. `connection_status` for the chosen target.
2. Diff local vs remote for scoped paths only.
3. Backup remote files before overwrite.
4. Upload minimal file set under child theme / project-owned paths.
5. Re-read remote or hit public URL to confirm.
6. Keep rollback copies ready.

Prefer MCP tools over manual FTP clients in this repo.
