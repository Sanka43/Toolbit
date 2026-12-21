# Home page copy (final)

Source of truth for the home page text. Replaces the draft copy in `docs/design/home-mockup.html`. Written for Pixel to drop into Blade. Sections are marked `## [id] Name`; the line after each heading says where it goes.

Facts this copy relies on (CLAUDE.md, current site): Toolbit is a catalogue; it hosts no files; every download button links to the tool's own public GitHub release (or the repo releases page as fallback); version and platforms come from the manifest / GitHub; no counts, ratings or download numbers appear in this copy. Category tiles keep showing their live tool count from the database, not from this file.

Meta (for `SeoManager`):
- Title (56 chars): `Toolbit: Free Open-Source Tools, Linked to GitHub Releases`
- Meta description (153 chars): `Toolbit is a catalogue of free, open-source apps for Windows, macOS, Linux and Android. Every download links to the developer's own GitHub release.`

---

## [hero] Hero
Place: `<h1>`, lead paragraph, then the search box. No copy change to the search placeholder ("Search tools").

**H1:** Free tools, straight from GitHub

**Subline:** Find open-source apps for Windows, macOS, Linux and Android. Every download button points to the developer's own GitHub release, never a re-upload.

---

## [what-is] What is Toolbit?
Place: `<h2>` in the SEO content block, first paragraph(s).

**H2:** What is Toolbit?

Toolbit is a catalogue of free, open-source apps. Each app is built and released by its own developers in a public GitHub repository. Toolbit does not make the apps and does not host them.

For every tool we write a plain page: what it does, which systems it runs on, how to install it, and a link to the official release. The version, release date and release notes come from GitHub, so the page shows what the developers actually published.

Toolbit is not affiliated with the projects it lists. Their licences, support and updates stay with their developers.

---

## [why-github] Why download from official GitHub releases?
Place: `<h3>` (or `<h2>`, Pixel's call) after "What is Toolbit?".

**Heading:** Why download from official GitHub releases?

A release on the project's own repository is the file its developers published. Download portals and mirror sites often wrap installers with extra software, or keep an old version online long after a fix came out.

Going to the source gives you three things:
- **The current version.** The latest release is the one the developers want you to use.
- **A changelog.** Release notes tell you what changed and what was fixed.
- **Open code.** You can read the project, check its issues and see whether other people use it.

Toolbit's download buttons only link to GitHub, and only to the repository named on that tool's page.

---

## [safety] Safety tips before you install
Place: the highlighted safety card (`<h3>` + list).

**Heading:** Safety tips before you install

- Check that the address starts with `github.com` and that the owner and repository match the repo shown on the tool page.
- Compare the version you got with the latest release on GitHub.
- Read the release notes and the open issues for known problems.
- Download only the file for your system (for example `.exe` for Windows, `.dmg` for macOS, `.apk` for Android).
- On Windows, an app without a paid code-signing certificate can trigger a SmartScreen warning. Continue only if the source checks out.
- On Android, an `.apk` from outside an app store needs you to allow installs from that source. Turn the setting off again afterwards.
- Open-source does not mean risk-free. Toolbit links to these projects but does not audit them, so treat each one as you would any program you download.

---

## [categories] Categories at a glance
Place: short paragraph under the category tiles or in the SEO block. Tile labels and tool counts come from the database.

**Heading:** Categories at a glance

Developer tools cover utilities for building, testing and device work, such as sideloading an app onto an iPhone. Games collect free open-source titles you can install on desktop and Android.

The other categories, such as text, image, PDF, calculators, generators, network and date and time, are listed but stay empty until a real, tested tool is added to them.

Note for Pixel: keep the "No tools yet" tile state as in the mockup; do not make empty categories look populated.

---

## [how-it-works] How Toolbit works
Place: the three-step strip. Same text as the mockup, kept as is.

1. **Find.** Search or browse by category. Each page explains what the tool does and which systems it runs on.
2. **Check the repo.** See the GitHub repository, the latest version and its release notes before you download anything.
3. **Download from GitHub.** The button opens the official release file on GitHub. Toolbit never hosts or changes the file.

---

## [faq] Frequently asked questions
Place: `<details>` list. Also emit as FAQPage JSON-LD from these same Q/A pairs (text must match the visible answers).

**Q1. Is Toolbit free?**
A: Yes. Toolbit charges nothing to browse or download. The tools themselves are released by their developers under their own licences, which are shown on the tool page when the project states one.

**Q2. Does Toolbit host the download files?**
A: No. Every download button links to the release file on the tool's own GitHub repository. If no matching file is found, the button opens that repository's releases page instead.

**Q3. How do I know which version I'm getting?**
A: The version and release date on each tool page come from the project's GitHub release. You can compare them with the repository's releases page before you install.

**Q4. Is every tool on Toolbit safe?**
A: Toolbit links only to public GitHub repositories and to the files their developers released, but it does not audit the code. Check the repository, read the release notes and follow the safety tips above before you install anything.

**Q5. Which systems do the tools run on?**
A: It depends on the tool. Each page lists the platforms the developer provides, such as Windows, macOS, Linux, Android or the web, with one download button per file.

**Q6. Can I suggest a tool?**
A: Yes, if it is open source and publishes releases in a public GitHub repository. Send the repository link through the contact page.
