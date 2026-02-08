# AI Content Classifier for WordPress

[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-blue.svg)](https://www.gnu.org/licenses/old-licenses/gpl-2.0.en.html)
[![WordPress: 6.0+](https://img.shields.io/badge/WordPress-6.0%2B-0073aa.svg)](https://wordpress.org)

**AI Content Classifier** is a professional-grade WordPress plugin that leverages the Google Gemini 1.5 Flash API to automate post categorization. Built with a focus on clean architecture and performance, it removes the manual effort of tagging content while ensuring your site's taxonomy remains consistent.

## 🚀 Key Features
- **Automated Taxonomy:** Analyzes post content on publish and suggests highly relevant categories.
- **Smart Cleanup:** Automatically removes the default "Uncategorized" tag if AI categories are found.
- **Optimized Performance:** Trims content before API transmission to ensure fast execution and lower latency.
- **Secure Configuration:** Dedicated Settings UI for API Key management using the WordPress Settings API.
- **Loop Protection:** Implements native WordPress hooks safely to prevent recursive save issues.

## 🛠️ Technical Implementation
This project was designed using Object-Oriented Programming (OOP) principles and follows WordPress Coding Standards:
- **Service Layer:** Uses `wp_remote_post` for secure, non-blocking asynchronous communication with external APIs.
- **Taxonomy Logic:** Uses `term_exists` and `wp_insert_term` to dynamically manage categories without duplication.
- **Data Integrity:** Implements rigorous sanitization and capability checks (`manage_options`).

## 📦 Installation
1. Download or clone this repository into your `wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to **Settings > AI Classifier** and enter your Google Gemini API Key.
4. Publish a new post and watch the AI categorize your content in real-time.

## 🤝 Contributing
Contributions are welcome! Please feel free to submit a Pull Request. This project follows the [GPLv2 License](https://www.gnu.org/licenses/gpl-2.0.html).

---
*Developed by **Syed Muhammad Arieb** - Engineering solutions at the intersection of AI and the Open Web.*
