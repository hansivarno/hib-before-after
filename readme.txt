=== HIB Before & After ===
Contributors: hansivar
Tags: before after, image comparison, image slider, photography
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Compare two images in a responsive before and after slider. Drag the divider, swipe, or use the arrow keys to see what changed.

== Description ==

Side-by-side photos shrink on a phone. Lay two views over each other so readers can see exactly what changed, from the grain in a restored floor to the highlights in a portrait.

**Features**

* Choose a horizontal or vertical reveal and set the starting position.
* Use six designs, change the labels, and adjust the frame, divider, and handle.
* Try seven illustrations before choosing images from your Media Library.

**Ways to use it**

* Show a photographer’s exposure correction with Photographer and a thin white divider.
* Compare a carpenter’s original facade and new cladding with the handle starting at 35%.

**Getting started**

Insert HIB Before & After in the editor. Choose the before and after photos in the sidebar. Start with two shots taken from the same position. Add useful alt text in the Media Library. Pick a design, then fine-tune the handle and labels. Set the direction and start position last. With both photos empty you can explore seven illustrated examples or hide the comparison.

**Shortcode example**

`[hib_before_after before="42" after="43" design="vertical" start="40"]`

If details seem to jump, match the cropping and camera angle first. Match before image reserves space using the first photo. Fill and crop trims the edges while Fit entire image leaves room around mismatched photos. A missing attachment hides the comparison until both images are available. On a phone, drag sideways to compare and swipe vertically to keep reading.

[Read the HIB Before & After guide](https://www.hansivar.no/hib-before-after.html#how)

**Privacy**

All features work locally without sharing. See External services for optional, private website sharing.

== External services ==

Website sharing is optional and off by default. Only an administrator who checks the consent box and selects Share once sends the website domain (no URL path), plugin identifier and a random removal key to HIB Tools at plugins.hansivar.no. This lets the developer privately see where this plugin is used. There is no background reporting. The service records the submission time and a hash of the key. It expires after 90 days. To remove it sooner, choose Withdraw and delete submission in this plugin before uninstalling. A withdrawal sends the same three fields to identify your own submission. Uninstalling alone does not contact the service.

[Service terms](https://www.hansivar.no/shop/terms/) · [Privacy policy](https://www.hansivar.no/shop/privacy/)

== Installation ==

1. Install HIB Before & After from Plugins > Add New Plugin or upload the plugin ZIP.
2. Activate it and open HIB Tools > Before & After in your dashboard.
3. Review the defaults in the live preview and save your changes. Add the HIB Before & After block or use the shortcode above to place it in a post or page.

== Frequently Asked Questions ==

= Can I use more than one comparison? =

Yes. Each block has its own image pair, labels and starting position. A visitor can use the arrow keys after focusing the slider.

= Does the automatic preview keep moving? =

The introduction runs once. A repeating demonstration has a pause control and stops on interaction. Both start still when the visitor prefers reduced motion.

= What do the numbers in the shortcode mean? =

The before and after numbers are WordPress media attachment IDs. Replace them with IDs from your Media Library. The start number is a percentage.

= What happens if I deactivate or delete the plugin? =

Deactivation keeps your settings. To remove them on deletion, select Erase settings in Plugin preferences and save before deleting the plugin.

== Screenshots ==

1. A visitor can drag the divider to compare two versions of the same view.
2. The settings page previews the comparison alongside the image and frame controls.
3. The Before & After block and its image controls in the WordPress editor.
4. A vertical reveal on a phone, with a handle that moves up and down.

== Changelog ==

= 1.0.2 =

* Add optional, private website sharing for site administrators. Sharing is off by default.
* Allow administrators to withdraw submissions or let them expire after 90 days.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.1 =

* Use literal translation strings and validate settings before preview and save.
* Improve handling of labels, form attributes, and save confirmations.
* Load component styles inside the block editor canvas.

= 1.0.0 =

* First public release of HIB Before & After.
* Compare two photos in the same frame with a divider visitors can move by mouse, touch or keyboard.
* Includes US English and Norwegian Bokmål.

== Upgrade Notice ==

= 1.0.2 =

This edition uses WordPress.org updates. Existing settings and content are preserved when you replace the previous HIB edition in place.

== Credits ==

Developed by Hans Ivar Bendiksen, HIB Tools. The settings panel uses Fraunces and Inter under the SIL Open Font License 1.1. Both license notices are included in the fonts folder.

== Source code ==

The PHP, JavaScript, and CSS are included in this plugin. No build step is required to use it.
