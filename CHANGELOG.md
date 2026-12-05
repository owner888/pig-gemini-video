# Changelog

What changed, newest first, in pig's format: `## Unreleased` while working, `## [x.y.z] - YYYY-MM-DD`
at release. The version lives in the git tag only.

## [0.1.2] - 2026-12-06

Requires pig 2.0.68 or newer.

### Changed

- Use the current upstream tool callback order (`id, params, signal, onUpdate, ctx`); tool behavior is unchanged.
- Use upstream-compatible command registration options; requires the matching pig checkout after 2.0.67.
- Use the upstream-compatible `sendMessage(message, options)` shape for the video analysis result. Requires the matching pig checkout after 2.0.67.

## [0.1.1] - 2026-12-04

Requires pig 2.0.65 or newer.

### Changed

- Resolve provider auth through the upstream-compatible model registry, dropping the duplicate context key lookup.

## [0.1.0] - 2026-11-10

### New Features

- **A package of its own** — video understanding is no longer bundled with pig: `pig install git:github.com/owner888/pig-gemini-video`. Same `analyze_video` tool, `/gemini-video` command and `geminiVideo.*` settings; `disabledExtensions: ["pig-gemini-video"]` carries over. `pig update` removes the old bundled copy.

### Changed

- The Antigravity route needs the `pig-antigravity` package, which is no longer bundled with pig either. Without it `auto` goes straight to the Gemini API key, and `geminiVideo.via: antigravity` says which package to install.
- On the Antigravity route the request identifies as the Antigravity CLI that package identifies as (1.4.0 today, `ANTIGRAVITY_USER_AGENT` overrides it), instead of a copy kept here that had stayed on 1.1.23.
