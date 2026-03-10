# Cox Page Builder (WordPress Plugin)

A lightweight WordPress admin page that helps you build a Claude Code prompt for generating page content.

## ✅ Installation

1. Copy this folder into a WordPress site's plugins directory:
   - `wp-content/plugins/cox-page-builder/`
2. Activate the plugin via **WP Admin → Plugins → Cox Page Builder**.
3. Open the builder under **WP Admin → Cox Page Builder**.

## 🔧 Usage

1. Fill in the form fields (page title, template, content, images, etc.).
2. Click **Generate Claude Prompt**.
3. Copy the output and paste it into Claude Code to generate the page.

## 📌 Notes / Customization

- All the logic lives in `cox-page-builder.php`.
- If you want to change the prompt text (e.g., add your brand name), edit the string that begins with:
  - `out += 'I need a new page built for my WordPress site.`

## 🚀 Moving this project into VS Code (or GitHub Codespaces)

### Option A: Open locally in VS Code

1. Open VS Code.
2. Choose **File → Open Folder...** and pick the repo folder (`IB-wordpress-theme`).
3. The project will load; you can edit the plugin in `cox-page-builder/cox-page-builder.php`.

### Option B: Open in GitHub Codespaces (recommended if you want cloud dev)

1. Push this repo to GitHub.
2. Click **Code → Codespaces → Create codespace** from the repo page.
3. Edit files inside the Codespace just like local VS Code.
