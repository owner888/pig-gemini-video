# pig-gemini-video — notes for agents

Video understanding for pig through Gemini, as a pig package. `README.md` says what it does; this
says how it is worked on. Keep this file under 100 lines.

## Shape

- `src/GeminiVideo.php` does the work: which route, the inline request, the Files API upload,
  the errors. `extensions/pig-gemini-video.php` registers the tool and the command and nothing
  else. pig's own, not a port of anything upstream.
- **The Antigravity route belongs to the `pig-antigravity` package.** The sign-in, the runtime
  model ids (`PigAntigravity\Routing`) and the client the endpoint expects
  (`PigAntigravity\AntigravityCli::userAgent()`) are asked of that package, never copied here: a
  copy of the User-Agent kept here once stayed three releases behind. `antigravityInstalled()`
  is the one place that decides whether the route exists.

## Rules

- No silent fallback: `catch` re-throws, or says on the progress line why another route is
  being used. No `@` suppression. `declare(strict_types=1)`.
- A token never reaches an error message or the debug log (`debug()` redacts).
- The developer's name does not appear in this repository; write "the developer".
- No composer dependencies. A git-installed package is not run through Composer, so the entry
  file registers the autoloader itself, and keeps its file name: pig names an extension by its
  file, and settings written when it was bundled reach it.
- Git (commit, tag, push) is the developer's; report which files changed.

## Tests

`PIG_DIR=~/Development/owner/pig ~/Development/owner/pig/vendor/bin/phpunit -c phpunit.xml`,
with `pig-antigravity` beside this package (or `PIG_ANTIGRAVITY_DIR`). Run them once more with
`PIG_ANTIGRAVITY_DIR=/nowhere` for the one test of what happens without it.

## Changelog

`CHANGELOG.md` in pig's format: `## Unreleased` while working, `## [x.y.z] - YYYY-MM-DD` at
release; the version lives in the git tag only.
