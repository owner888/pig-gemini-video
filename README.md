# pig-gemini-video

Video understanding for the [pig](https://github.com/owner888/pig) coding agent, whatever model is in use. Most models only see images; Gemini watches video — motion, audio, on-screen text, UI flows. This gives any model pig talks to a tool that hands Gemini a local video and brings back its answer as text.

[中文](README.zh-CN.md)

## Installation

```bash
pig install git:github.com/owner888/pig-gemini-video
```

No Composer dependencies. Requires pig 2.0.68 or newer with the upstream message-object, registration-options and tool callback APIs. Video understanding was bundled with pig until it became this package. `pig update` removes the old bundled copy and prints the install line above; your `geminiVideo.*` settings and `disabledExtensions: ["pig-gemini-video"]` carry over.

## What it adds

| | |
| --- | --- |
| **`analyze_video` tool** | The model passes a `path` (absolute, or relative to the working directory) and optionally a `prompt`; Gemini's answer comes back as text |
| **`/gemini-video <path> [prompt]`** | The same analysis, put into the conversation as a message to talk about next, without starting a turn |

Formats: mp4, mov, m4v, webm, mkv, avi, mpeg, mpg, 3gp, flv, wmv.

## Two ways to reach Gemini

| Route | Needs | Videos |
| --- | --- | --- |
| `gemini` | A Gemini API key: sign in to Google with `/login`, or set `GEMINI_API_KEY`. Billed per token | Up to 14MB inline; larger ones through the Files API, deleted again afterwards |
| `antigravity` | The [pig-antigravity](https://github.com/owner888/pig-antigravity) package installed and `/login antigravity`. Already paid for by the subscription | Up to 14MB, inline only |

`geminiVideo.via` in `settings.json` (or `PIG_GEMINI_VIDEO_VIA`) picks one. The default, `auto`, uses Antigravity when that package is installed, you are signed in and the video fits; otherwise, or when that attempt fails, the API key.

Without pig-antigravity installed there is only the `gemini` route: `auto` goes straight to the key, and `antigravity` says which package to install.

## Settings

| Setting | Environment | |
| --- | --- | --- |
| `geminiVideo.via` | `PIG_GEMINI_VIDEO_VIA` | `auto` (default), `gemini` or `antigravity` |
| `geminiVideo.model` | `PIG_GEMINI_VIDEO_MODEL` | The model on the `gemini` route (default `gemini-3.8-flash`) |
| `geminiVideo.antigravityModel` | `PIG_GEMINI_VIDEO_AG_MODEL` | The model on the `antigravity` route (default `gemini-3.8-flash`) |
| | `PIG_GEMINI_VIDEO_DEBUG=1` | Logs failed responses to `~/.pig/agent/logs/gemini-video-debug.log`, tokens removed |

The environment wins over the setting.

## Development

The tests run against a pig checkout:

```bash
PIG_DIR=~/path/to/pig ~/path/to/pig/vendor/bin/phpunit -c phpunit.xml
```

`PIG_DIR` defaults to a `pig` directory next to this package. The tests sign in to a fake Antigravity, so they also need the pig-antigravity package: `PIG_ANTIGRAVITY_DIR`, else a `pig-antigravity` directory next to this one. Without it all but one are skipped, and that one checks what this package does when Antigravity is not installed.

## License

MIT — see [LICENSE](LICENSE).
