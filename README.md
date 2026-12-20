# BuzzMag 3D News Portal — User & Administrator Guide

> **Theme Version:** 3.2.7  
> **Original Author:** FlatLayers  
> **Rebranded by:** Tiran Jayawardhana ([jayawardhana.tiran@gmail.com](mailto:jayawardhana.tiran@gmail.com))  
> **Architecture:** Modern 3D Card Sri Lankan News Portal  
> **Directory Slug:** `buzzmag`  
> **Release Package:** `dist/buzzmag-3.2.7.zip`

---

## 1. Overview of the Portal

BuzzMag has been redesigned into a high-performance **3D Card Sri Lankan News & Magazine Portal**.
- **Visual Design:** Elevated 3D cards with rounded corners (`12px–14px`), crisp contour drop shadows, and responsive hover physics.
- **Desktop Homepage Layout:** 3-column layout with Lead Story hero, 10 Latest News + 4-Day Most Viewed, 4 Category blocks (5 posts each), 4 standalone Video Channels, Top Stories of the Day (`දවසේ ප්‍රධාන පුවත්`), Cartoon of the Day, WhatsApp Community Banner, Astrology (Rahu Kalaya, Subha/Maru Dishawa), Calendar, Advertise/Facebook/TikTok Banners, Below Sections (Politics & Featured Stories), and customizable Desktop Ad Spaces.
- **Mobile Homepage Layout:** Single-stream flow optimized for smartphones: Lead Story → Latest 10 → Top Stories of the Week (6) → Category blocks (3 each, interleaved with 300×300 ad slots) → Mobile Utilities stack (Video Channels, Top Stories of the Day, Cartoon, Twin Vertical Ads, WhatsApp, Astrology, Calendar, Advertise, Facebook, TikTok).
- **Inner Post & Category/Page Layout:** 70/30 split layout where the main content and the 6-category sidebar start at the **exact same vertical top baseline**. Below the article: Latest 6 News and Most Read (staged 96-hour window, 6 posts). On mobile, sidebar ads #3 and #4 are hidden server-side and the mobile utilities stack renders cleanly below the sidebar.

---

## 2. How Post Suggestion & Query Engines Work

### A. Homepage (Desktop View)

| Section | Query & Suggestion Logic | Post Count | How to Manage / Override |
|---|---|:---:|---|
| **Lead Post (Hero)** | Queries newest post with `_buzzmag_is_lead_post = 'yes'`. Falls back to latest post if none marked. | 1 | Check/uncheck **"Mark as Lead Post"** box in the Post Editor sidebar. |
| **Column 1: Latest News** | Queries newest published posts, **automatically excluding** the active Lead story so there are never duplicates. | 10 | Automatic by publication date/time. Format: `[Image] - [Title / Date]`. |
| **Column 1: Top Viewed (4 Days)** | Queries posts published in the last 4 days, sorted by highest view count (`post_views_count` DESC). Gracefully falls back if under 4 days. | 1 | Driven automatically by readership traffic. Format: `[Image] - [Title / Date]`. |
| **Column 2: Category Blocks** | Queries the 5 latest posts from each of the 4 main categories: Local, Off Road / Foreign, Business, Sports. | 5 each (20 total) | Fully customizable in `Appearance > Customize > 3D News Portal Settings`. You can remap category slugs and rename titles anytime. |
| **Column 3: 4 Video Channels** | Independent 3D cards for Channel 1, Channel 2, Channel 3, and Channel 4. Video 1 has large playable overlay; Videos 2–5 have compact rows. | 5 each (20 total) | Configure Channel titles, badge pills, theme colors, and 5 video URLs/titles per channel in `Appearance > Customize > 3D News Portal Settings > Video Channels`. |
| **Below Sections: Politics & Featured** | Queries 6 posts each from the `politics` and `featured` categories. Rendered in a clean 3-column card grid with generous 70px separation and 205px uncropped image framing. | 6 each (12 total) | Configure category slugs in `Appearance > Customize > 3D News Portal Settings`. |

---

### B. Homepage (Mobile View)

Automatically activates on screens smaller than `992px`:
1. **Lead Post Hero Card (3D)**: Displays the current lead story.
2. **Latest 10 Posts**: Single-column stream of horizontal `[Image] - [Title / Date]` 3D cards.
3. **Top Stories (This Week)**: 6 highest-viewed posts published in the past 7 days.
4. **Category Blocks**: 3 posts from each of the 6 categories (Local, Off road, Business, Sports, Foreign, Featured).
5. **Video & Utility Stream**: Standalone cards for the 4 Video Channels, Astrology (Rahu Kalaya), WhatsApp Community Banner, and Cartoon of the Day.
6. **Modern Footer**.

---

### C. Inner Article Page (`single.php`)

| Block | Query & Suggestion Logic | Post Count | How to Manage |
|---|---|:---:|---|
| **Top Article & Sidebar Alignment** | The post image and the right-hand sidebar start on the **exact same top baseline** (`align-items: flex-start; gap: 32px;`). | — | Default in single post view. For no sidebar, pick the "Full Width Post" template. |
| **Sidebar 6 Categories** | Displays 3 posts each from Local, Off road, Business, Sports, Foreign, and Featured. Each category is an individual 3D card with a 25px bottom margin. | 3 each (18 total) | Category assignments and slugs can be updated in Customizer. |
| **Under-Post: Related News (සබැදි පුවත්)** | Queries up to 6 published posts sharing any tag (`tag__in`) with the current post within the last **14 days (2 weeks)**, newest first, excluding the current article. Hidden automatically if no matching tagged posts exist. | Up to 6 | Driven automatically by post tags (`Posts > Tags`). |
| **Under-Post: Latest News** | Queries 6 newest posts, automatically excluding the current article being read. | 6 | Automatic based on publication timestamp. |
| **Under-Post: Most Read (36 Hours)** | Queries posts published within the last 36 hours, ordered by view count (`post_views_count` DESC). If fewer than 6 exist, automatically backfills with all-time most-viewed posts. | 6 | Driven automatically by readership traffic within a rolling 36-hour window. |

---

## 3. How to Manage Everything in WordPress Admin

### 1. Setting a Lead Post
1. Go to **wp-admin > Posts > Add New** (or **Edit** an existing post).
2. In the right-hand sidebar (or below the content editor in Classic Editor), locate the **"Lead Post Setting (ප්‍රධාන පුවත)"** box.
3. Check the box **"Mark as Lead Post (ප්‍රධාන පුවතක් ලෙස සකසන්න)"**.
4. Click **Publish** or **Update**.
5. *Result:* This post immediately becomes the main Hero story on desktop and mobile. Column 1's "Latest 10" automatically excludes it to prevent duplicate headlines.

### 2. Customizing Categories & Slugs
1. Go to **wp-admin > Appearance > Customize > 3D News Portal Settings**.
2. Expand **Category Slugs & Section Titles**:
   - **Local News**: Slug (default: `local`) & Title (default: `දේශීය පුවත් (Local News)`)
   - **Off Road / Foreign**: Slug (default: `off-road`) & Title (default: `පිටරට / Off Road (Foreign)`)
   - **Business**: Slug (default: `business`) & Title (default: `ව්‍යාපාරික පුවත් (Business)`)
   - **Sports**: Slug (default: `sports`) & Title (default: `ක්‍රීඩා පුවත් (Sports)`)
   - **Foreign**: Slug (default: `foreign`) & Title (default: `විදේශීය පුවත් (Foreign)`)
   - **Featured**: Slug (default: `featured`) & Title (default: `විශේෂාංග (Featured Stories)`)
   - **Politics**: Slug (default: `politics`) & Title (default: `දේශපාලන (Politics)`)
3. *Flexibility:* If you ever want to change a category (e.g., swap "Off Road" with "Technology"), simply create the category in WordPress (`Posts > Categories`), then set the slug to `technology` and title to `තාක්ෂණික (Technology)`. The entire site adapts instantly!

### 3. Managing the 4 Video Channels (5 Videos Each)
1. Go to **wp-admin > Appearance > Customize > 3D News Portal Settings > Video Channels**.
2. For each channel (1 to 4):
   - **Channel Title**: e.g., `Channel 1 - Biz Today (ව්‍යාපාරික පුවත්)`
   - **Channel Badge Tag**: e.g., `Biz Today`
   - **Accent Color**: Choose any brand color hex
   - **5 Videos**: For each video (1 through 5), enter a custom **Video Title** and paste a **YouTube or Vimeo URL**.
3. *Automatic Thumbnails:* The theme automatically extracts high-definition YouTube/Vimeo video thumbnails and generates playable overlay links.

### 4. Managing Astrology (Rahu Kalaya, Subha & Maru Dishawa)
- **Automatic Calculations:** The theme includes a built-in astrological calculation engine covering Sunday through Saturday with traditional Sri Lankan times and directions.
- **Manual Overrides:**
  - Go to **Appearance > Customize > 3D News Portal Settings > Astrology & Rahu Kalaya**.
  - Enter custom text for **Rahu Kalaya Override**, **Subha Dishawa Override**, or **Maru Dishawa Override** whenever you need to publish special auspicious times or holiday adjustments.
  - Leave blank to keep the automatic calculations.

### 5. Managing Top Stories of the Day (`දවසේ ප්‍රධාන පුවත්`)
1. Go to **Appearance > Customize > 3D News Portal Settings > Top Stories of the Day**.
2. Click **Select Image** and upload today's summary graphic.
3. Customize the **Title** (default: `දවසේ ප්‍රධාන පුවත් (Top Stories of the Day)`), optional **Caption / Description**, and optional **Link URL** (defaults to image lightbox if left blank).
4. *Built-in Fallback:* If no image has been uploaded yet, the theme displays `img/top-stories-placeholder.svg`.

### 6. Managing Cartoon of the Day
1. Go to **Appearance > Customize > 3D News Portal Settings > Cartoon of the Day**.
2. Click **Select Image** and upload today's cartoon graphic.
3. Enter a custom **Title**, optional **Caption / Description**, and optional **Link URL** (defaults to image lightbox if left blank).
4. *Built-in Fallback:* If no image has been uploaded yet, the theme displays an SVG placeholder (`img/cartoon-placeholder.svg`) so your site never displays broken image icons.

### 7. Managing Ad Spaces (Desktop & Mobile)
1. Go to **Appearance > Customize > Ad Spaces (Desktop & Mobile)**.
2. **Customer Image Banner Ad (Variable Height — Between Stacked Ads #1 & #2)**:
   - Upload any customer banner image from the **WordPress Media Library** (`custom_customer_ad_image`), with optional click URL (`custom_customer_ad_link`), alt text (`custom_customer_ad_alt`), master enable toggle (`custom_customer_ad_enabled`), and per-location visibility checkboxes (Homepage Top, Homepage Bottom, Single Post & Category Top, Single Post & Category Bottom).
   - Automatically scales proportionally up to `718px` wide on desktop (e.g., `970×90` renders at `718×67`) and full width on mobile with `height: auto`, supporting variable banner aspect ratios without cropping or dead whitespace.
3. **Customer Sidebar Image Ad (Variable Height — Homepage 3rd Column & Post/Category Sidebar)**:
   - Upload a customer sidebar ad image from the **WordPress Media Library** (`custom_sidebar_ad_image`), with optional click URL (`custom_sidebar_ad_link`), alt text (`custom_sidebar_ad_alt`), master enable toggle (`custom_sidebar_ad_enabled`), selectable placement (`custom_sidebar_ad_position`: Top of Sidebar, After 1st Card, Middle, or Bottom), and per-sidebar visibility checkboxes (`custom_sidebar_ad_show_home_col3`, `custom_sidebar_ad_show_post_sidebar`).
   - Renders centered up to `300px` wide with `height: auto`, supporting square (`300×300`), rectangle (`300×250`), portrait (`300×600`), or any custom aspect ratio without distortion.
4. **Homepage Desktop Ads**:
   - Lead Top & Bottom (728×90 stacked pairs).
   - Column 3 Ads: Top (`home_col3_top`), Ad #1 (`home_col3_ad_1` — dynamically moves after Calendar if Video Channels are hidden), Twin Vertical Ads (`home_col3_vert_1` & `home_col3_vert_2`), Ad #2 (`home_col3_ad_2`, after WhatsApp Banner), and Ads #3 & #4 (`home_col3_ad_3`, `home_col3_ad_4`).
   - **Column 1 & 2 Placement Toggle** (`show_col3_last_ads_in_col12`): When enabled, places `home_col3_ad_3` after Latest News (Column 1) and `home_col3_ad_4` after Local News (Column 2) instead of at the bottom of Column 3.
5. **Homepage Mobile Ads**:
   - Between Latest News & Top Stories (`mobile_home_between_latest_1`, `mobile_home_between_latest_2`).
   - Interleaved between Mobile Category Cards (`home_col3_top` after Local, `home_col3_ad_1` after Off Road, `home_col3_ad_2` after Business).
   - Twin Vertical Ads (`home_col3_vert_1`, `home_col3_vert_2`) rendered inside the mobile homepage utilities stack after Cartoon of the Day.
6. **Single Post & Category Sidebar Ads (11 Slots)**:
   - Top & Bottom of post image / category archive (`post_img_top_1/2`, `post_img_bottom_1/2`).
   - Side Panel: Top (`post_sidebar_top`), Ad #1 (after Local), Twin Vertical Ads (after Political), Ad #2 (after Off Road), Ad #3 (after Business — desktop only), Ad #4 (after Sports — desktop only).

### 8. Managing the WhatsApp Community Banner & Social Cards
1. Go to **Appearance > Customize > 3D News Portal Settings**.
2. Configure the **WhatsApp Community Banner**, **Advertise With Us** (WhatsApp link), **Facebook Page Card**, and **TikTok Banner** (titles, descriptions, links, button text, and visibility toggles).

### 9. Managing the Modern Footer
1. Go to **Appearance > Customize > 3D News Portal Settings > Footer Settings**.
2. Update the **Footer Mission / Description Text** (Sinhala and English).
3. Connect your official social links under **Appearance > Customize > Social Icons** (Facebook, YouTube, WhatsApp, Twitter, Instagram).
4. Menu links in the footer can also be assigned in **Appearance > Menus > Footer Menu**.

---

## 4. Key Theme Files Map

```
buzzmag/
├── functions/
│   ├── ads-management.php         Centralized ad rendering engine (single, stacked, twin vertical, sticky bottom)
│   ├── lead-post.php              Lead post meta box & query helper
│   ├── news-loops.php             Query engine: latest, top-viewed (4d/96h/week), category cards, 3D card renderers
│   ├── sri-lankan-utilities.php   Desktop & Mobile utilities stacks: Video Channels, Top Stories, Cartoon, Astrology, Calendar, Social banners
│   └── customizer.php             Customizer settings panel with all portal & ad space controls
├── includes/
│   ├── home-desktop.php           Desktop 3-column layout, Col 1/2 300x300 ad slots & below sections
│   ├── home-mobile.php            Mobile single-stream layout with category-interleaved ads
│   └── single-post-widgets.php    Single post under-post blocks (Latest 6, Most Read 96h 6) and 6-cat sidebar
├── css/
│   └── 3d-components.css          3D card physics, horizontal news cards, standalone channel cards, ad containers, dark mode
├── img/
│   ├── cartoon-placeholder.svg    Clean fallback graphic for cartoon widget
│   └── top-stories-placeholder.svg Clean fallback graphic for Top Stories of the Day (දවසේ ප්‍රධාන පුවත්)
├── single.php                     Single post template (image and sidebar aligned at top)
├── category.php                   Modern 3D category archive template
├── page.php                       Modern 3D page template
├── templates/                     Post and page layout templates
├── footer.php                     Modern footer
└── build-zip.ps1                  Build script for generating uploadable zip
```

---

## 5. Deployment to Live Hosting

To deploy updates to your live WordPress hosting:
1. Run `pwsh -File .\build-zip.ps1` in your terminal.
2. Locate the output zip: `dist/buzzmag-3.2.7.zip`.
3. In your live WordPress admin:
   - Go to **Appearance > Themes > Add New > Upload Theme**.
   - Select `buzzmag-3.2.7.zip` and click **Install Now**.
   - Click **Replace active with uploaded**.
4. All existing Customizer settings, menus, and widgets are preserved because the directory slug remains `buzzmag`.

