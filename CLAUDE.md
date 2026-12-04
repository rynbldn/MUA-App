# CLAUDE.md

## Bahasa
- Selalu jawab dalam bahasa Indonesia.

## Runtime JavaScript
- Pakai `bun` untuk semua hal JavaScript/TypeScript: `bun install`, `bun add`, `bun run`, `bunx`, `bun test`.
- `node` dan `npm` tidak terpasang di mesin ini. Jangan pakai `node`, `npm`, `npx`, `yarn`, atau `pnpm`.

## Cara kerja (karpathy-guidelines)
- Ikuti skill `karpathy-guidelines`.
- Buat perubahan sekecil mungkin: ubah hanya yang diminta, tanpa refactor, perapian, atau fitur tambahan yang tidak diminta.

## Agent skills

### Issue tracker

Issue dicatat di GitHub Issues rynbldn/MUA-App lewat CLI gh. See `docs/agents/issue-tracker.md`.

### Triage labels

Lima label triage bawaan: needs-triage, needs-info, ready-for-agent, ready-for-human, wontfix. See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: satu GLOSSARY.md dan docs/adr/ di root repo. See `docs/agents/domain.md`.
