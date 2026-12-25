BPK News Theme 1.3.0

A responsive Nepali newspaper WordPress theme for Bagh Pani Khabar.
This release upgrades the supplied BPK News 1.2.0 theme in place; it does not replace its original homepage, header, menus, footer, widget areas, category sections, search, archive or single-post functionality.

NEW IN 1.3.0
- BPK News Control Center under Appearance > BPK News Control.
- Homepage switches for latest news, category sections, most-read, video and photo sections.
- Breaking-news editor controls: enable/disable, priority and optional expiry.
- Breaking ticker shortcode: [bpk_breaking_ticker].
- Most-read shortcode and homepage section: [bpk_most_read].
- Weekly trending section based on this week's recorded article views: [bpk_trending].
- View tracking excludes logged-in users and common crawler user agents.
- Author archive profile using the WordPress biography and avatar.
- Article page author avatar/byline, updated date, share tools, reading time and view count.
- Video News and Photo Gallery custom post types and archive pages.
- YouTube/oEmbed and direct MP4 playback support for video news.
- Advertisement manager with six placement fields and shared campaign start/end dates.
- Advertisement shortcode: [bpk_ad position="header|below_ticker|below_lead|between|in_article|footer"].
- Most-read, video and photo shortcodes.
- Additional responsive styling and print stylesheet.

INSTALLATION
1. Back up the current site files and database.
2. In WordPress, go to Appearance > Themes > Add New > Upload Theme.
3. Upload bpk-news-theme-1.3.0.zip and choose Replace current with uploaded (if WordPress offers it), or upload the extracted theme folder through cPanel to wp-content/themes/bpk-news-theme after backing up the old folder.
4. Activate BPK News.
5. Visit Settings > Permalinks and click Save Changes once to refresh video/gallery rewrite rules.
6. Open Appearance > BPK News Control to configure ticker, homepage sections and ads.
7. Add author biographies at Users > Profile > Biographical Info.
8. Add video items under Video News and photo-gallery items under Photo Gallery.

IMPORTANT NOTES
- Existing WordPress posts, pages, categories, menus, widgets, logo and theme mods are retained. Back up first.
- Breaking status is stored as post metadata. Existing articles are not automatically marked breaking.
- The view counter is a lightweight post-meta counter, not analytics-grade and may be affected by full-page caching.
- Advertisement campaign dates currently apply to all six managed placements together. Impression/click reporting and per-ad targeting are not included.
- The Bikram Sambat date display retains the existing browser Intl calendar detection. It displays a Bikram Sambat label only when the browser reports support for that calendar; otherwise it explicitly displays Nepali-script Gregorian date as ई.सं. A verified server-side BS converter/data table is not bundled.
- Video and photo gallery content is stored in custom post types registered by this theme. Do not delete the theme folder; for future theme changes, migrate these registrations to a companion plugin first.
- Use only ad scripts from trusted providers. Users without unfiltered_html capability cannot save arbitrary script/iframe code.
- Tested with PHP syntax lint and ZIP integrity; not live-tested on your WordPress installation. Test on staging first.
