# Image Watermark – Transparency Fix (GD)

## Overview

This patch addresses an issue in the GD-based watermarking path where transparent PNG (and WebP) watermarks were rendered with a black background when applied to transparent images. The root cause was the use of `imagecopymerge()`, which does not preserve alpha transparency correctly.

The changes below modify how images are loaded, resized, and composited so that PNG/WebP transparency is preserved end-to-end.

---

## Problem Description

When using GD:

- Applying a transparent PNG watermark on a transparent PNG/WebP base image caused the watermark’s transparent regions to appear with a black background.
- This occurred because `imagecopymerge()` flattens alpha and does not support full per-pixel transparency.

---

## Technical Changes

### 1. Alpha-Safe Image Loading (`get_image_resource`)

**File/Method:**  
`Image_Watermark` class → `private function get_image_resource( $filepath, $mime_type )`

**Changes:**

- Removed unnecessary transparent fills that were applied after image creation.
- Ensured PNG and WebP images are loaded with alpha handling configured correctly:

```php
case 'image/png':
    $image = imagecreatefrompng($filepath);
    imagealphablending($image, false);
    imagesavealpha($image, true);
    break;

case 'image/webp':
    $image = imagecreatefromwebp($filepath);
    imagealphablending($image, false);
    imagesavealpha($image, true);
    break;
# Easy-Watermark
