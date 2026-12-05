# pig-gemini-video

给 [pig](https://github.com/owner888/pig) 编程智能体用的视频理解，不管当前用的是哪个模型。多数模型只能看图片；Gemini 能看视频——动作、声音、画面上的文字、界面流程。这个包给 pig 对话的任何模型加一个工具：把本地视频交给 Gemini，把它的回答以文本带回来。

[English](README.md)

## 安装

```bash
pig install git:github.com/owner888/pig-gemini-video
```

没有 Composer 依赖。需要 pig 2.0.68 或更新版本的上游消息对象、注册选项与工具回调 API。视频理解原先随 pig 自带，现在是这个包。`pig update` 会删掉旧的自带副本并打印上面这行安装命令；已有的 `geminiVideo.*` 设置和 `disabledExtensions: ["pig-gemini-video"]` 继续有效。

## 它带来什么

| | |
| --- | --- |
| **`analyze_video` 工具** | 模型传入 `path`（绝对路径，或相对工作目录），可选传 `prompt`；Gemini 的回答以文本返回 |
| **`/gemini-video <path> [prompt]`** | 同样的分析，结果作为一条消息放进对话供接下来讨论，不触发新一轮 |

支持的格式：mp4、mov、m4v、webm、mkv、avi、mpeg、mpg、3gp、flv、wmv。

## 两条到 Gemini 的路

| 路径 | 需要 | 视频大小 |
| --- | --- | --- |
| `gemini` | Gemini API key：用 `/login` 登录 Google，或设置 `GEMINI_API_KEY`。按 token 计费 | 14MB 以内内联发送；更大的走 Files API，用完即删 |
| `antigravity` | 已安装 [pig-antigravity](https://github.com/owner888/pig-antigravity) 包并 `/login antigravity`。费用已含在订阅里 | 14MB 以内，只能内联 |

用 `settings.json` 里的 `geminiVideo.via`（或 `PIG_GEMINI_VIDEO_VIA`）选择。默认的 `auto`：装了那个包、已登录且视频放得下时走 Antigravity；否则，或那次尝试失败时，走 API key。

没装 pig-antigravity 时只有 `gemini` 这一条路：`auto` 直接用 key，`antigravity` 会提示该装哪个包。

## 设置

| 设置 | 环境变量 | |
| --- | --- | --- |
| `geminiVideo.via` | `PIG_GEMINI_VIDEO_VIA` | `auto`（默认）、`gemini` 或 `antigravity` |
| `geminiVideo.model` | `PIG_GEMINI_VIDEO_MODEL` | `gemini` 路径用的模型（默认 `gemini-3.8-flash`） |
| `geminiVideo.antigravityModel` | `PIG_GEMINI_VIDEO_AG_MODEL` | `antigravity` 路径用的模型（默认 `gemini-3.8-flash`） |
| | `PIG_GEMINI_VIDEO_DEBUG=1` | 把失败的响应记到 `~/.pig/agent/logs/gemini-video-debug.log`，已去掉 token |

环境变量优先于设置。

## 开发

测试对着一份 pig 检出运行：

```bash
PIG_DIR=~/path/to/pig ~/path/to/pig/vendor/bin/phpunit -c phpunit.xml
```

`PIG_DIR` 默认是本包旁边的 `pig` 目录。测试会登录一个假的 Antigravity，所以还需要 pig-antigravity 包：`PIG_ANTIGRAVITY_DIR`，否则取本包旁边的 `pig-antigravity` 目录。没有它时只跑一个测试，其余跳过；那一个检查的是没装 Antigravity 时本包的行为。

## 许可

MIT，见 [LICENSE](LICENSE)。
