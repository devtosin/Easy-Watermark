# Improved GD Image Transparency Handling for WordPress Watermark Plugin Easy Watermark by Wojtek Szałkiewicz 

This repository contains updated code for improving transparency handling in the plugin. The changes ensure correct processing of PNG, WebP, and AVIF images when applying watermarks — including full alpha-channel preservation.

---

## 📌 Overview

The plugin incorrectly process images with transparency, resulting in:

- Black backgrounds behind watermark images  
- Entire PNG/WebP images turning black  
- Loss of transparency after watermarking  
- Missing support for WebP and AVIF formats  

These issues stem from limitations or misuses of GD’s default behavior when working with transparent images.

This repository includes updated classes and helpers that fully resolve these issues.

---

## 📁 Updated Components

The following plugin components were modified:

- `AttachmentProcessorGD` (core image processor)
- `Image` helper (supported MIME detection)
- `Watermark` model (default supported formats)

Each file has been updated to correctly handle transparency and modern formats.

---

## 🛠️ Technical Fixes

### **1. Transparent Canvases Initialized Correctly**

GD’s `imagecreatetruecolor()` creates a **black canvas** unless you manually initialize it.

To fix this, new canvases are now created with:

```php
imagealphablending($img, false);
imagesavealpha($img, true);
$transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
imagefill($img, 0, 0, $transparent);
