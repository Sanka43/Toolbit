<?php

/*
 * Home page FAQ: the single source for the visible FAQ section and the FAQPage JSON-LD.
 * Text from Quill's final docs/content/home-copy.md [faq].
 * Plain text only (escaped on output).
 */
return [
    'faq' => [
        ['q' => 'Is Toolbit free?', 'a' => 'Yes. Toolbit charges nothing to browse or download. The tools themselves are released by their developers under their own licences, which are shown on the tool page when the project states one.'],
        ['q' => 'Does Toolbit host the download files?', 'a' => "No. Every download button links to the release file on the tool's own GitHub repository. If no matching file is found, the button opens that repository's releases page instead."],
        ['q' => "How do I know which version I'm getting?", 'a' => "The version and release date on each tool page come from the project's GitHub release. You can compare them with the repository's releases page before you install."],
        ['q' => 'Is every tool on Toolbit safe?', 'a' => 'Toolbit links only to public GitHub repositories and to the files their developers released, but it does not audit the code. Check the repository, read the release notes and look at the open issues before you install anything.'],
        ['q' => 'Which systems do the tools run on?', 'a' => 'It depends on the tool. Each page lists the platforms the developer provides, such as Windows, macOS, Linux, Android or the web, with one download button per file.'],
        ['q' => 'Can I suggest a tool?', 'a' => 'Yes, if it is open source and publishes releases in a public GitHub repository. Send the repository link through the contact page.'],
    ],
];
