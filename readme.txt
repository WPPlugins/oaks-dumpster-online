=== Oaks Dumpster Online === 

Contributors: jrmoser
Tags: dumpster, waste hauling, roll-off, online ordering, booking
Requires at least: 5.3
Requires PHP: 7.0
Tested up to: 7.2
Stable tag: 2.5.0
License: GPLv2 or later 
License URI: http://www.gnu.org/licenses/gpl-2.0.html 

Online dumpster ordering for Oaks Dumpster: customers pick a size, date and pay, and the order books straight into dispatch.

==== IMPORTANT ====

The Oaks Dumpster Online plugin lets website visitors order dumpster services from the waste hauler who runs the site. The plugin talks to the Oaks Dumpster API over SSL, described here: https://www.oaksdumpster.software/api/word-press-plugin.html. Oaks Dumpster is an enterprise system for managing waste hauling, such as order management and dispatch, and the plugin passes the visitor's order into it. The information a visitor enters is used only by the hauler the visitor is ordering from, to provide the service the visitor requested. It is not sold or licensed, and it is not shared with anyone other than the services listed under External services below. The plugin does not track visitors.


Questions may be directed to James Moser President / Lead Developer of Cairn Applications 603 546 6751 ext 101 or jim@cairnapps.com

==Importing Plugin == 

To import “Oaks Dumpster” plugin into WordPress. User needs to navigate to “Upload Plugin” feature under the Plugins area in the WordPress dashboard. 
 
== Activating Plugin == 

To activate the “Oaks Dumpster” plugin user need to navigate to “Installed Plugins” section under the Plugins area in the WordPress dashboard.  
Here user will get list of all the installed plugins, from this list user need to find “Oaks Dumpster Online” and click on “Activate”. 
 
== Setting up Oaks Dumpster Online == 

To update setting of “Oaks Dumpster Online” user need to access plugin setting using  “Oaks Dumpster” feature from the sidebar are of admin panel, and then update all required fields.

Among those required fields is the Google API key. You will need it or the plugin won't function. To obtain a Google API key, follow the steps below:

1. Go to "https://cloud.google.com/maps-platform/" and click on "Get Started"
2. A pop up window will open, asking you to select a product(s); select maps and places.
3. Login to or create a google account, then enter a project name and create a billing account.
4. After you billing account is created, you will be prompt with another option, allowing you to
   enable google maps platform. Click next, and google will respond with an api key. This method will
   activate all google maps platform API(s). However, you can go back and remove the ones you wont need
   for this plugin. The APIs you will need are: Distance Matrix API, Geocoding API,
   Maps JavaScript API, Places API and Routes API.

You will find an option called API Mode. in TEST mode, the system will return a URL with which you can validate
the variables sent to Oaks Dumpster. Mode TEST posts will not render for the hauler. 
 
== Using Plugin in front end == 
 
To use the plugin at front of the WordPress site user needs to create a new page and use the shortcode [oaks-dumpster-online] in the page or the user can add the shortcode [oaks-dumpster-online] in any existing page where user wants to use the plugin. 

== External services ==

This plugin relies on the following external services. It cannot price or place orders without them.

= Oaks Dumpster API =

The Oaks Dumpster API (https://www.oaksdumpster.software/controller.html) is the hauler's order management and dispatch system, provided by Cairn Applications, Inc. The plugin uses it to sign in to the hauler's account, to load prices, availability, the state list and transaction classes, and to place orders.

* While a visitor fills in the ordering form, the site's server sends the hauler's Oaks Dumpster username and password, the plugin version, the site's local date and time, and what the visitor has entered so far: ZIP or postal code, container size, requested delivery and pick-up dates, the driving distance to the job site, and the transaction class when that field is used.
* When the visitor places the order, the site's server sends the order: the visitor's contact details, job site address, billing address, payment card details for the charge, and the order selections.

Terms of use: https://www.oaksdumpster.software/forms/EULA.html
Privacy policy: https://www.oaksdumpster.software/forms/privacy.html

= Google Maps Platform =

Google Maps Platform is provided by Google LLC. The plugin uses it to locate the job site address and to work out the driving distance from the hauler's yard, which is used to price the order. The hauler's Google API key is sent with every request.

* Maps JavaScript API and Places API: loaded in the visitor's browser on the page with the ordering form, for address entry. Google receives the visitor's IP address, browser details and the address text the visitor types.
* Geocoding API: when the visitor submits a job site address, the site's server sends that address to Google to get its coordinates.
* Distance Matrix API or Routes API: the site's server then sends the coordinates of the hauler's yard and of the job site to get the driving distance and time.

Terms of service: https://cloud.google.com/maps-platform/terms
Privacy policy: https://policies.google.com/privacy

= Google Fonts =

The Material Icons font is loaded from Google Fonts (fonts.googleapis.com, provided by Google LLC) in the visitor's browser on the page with the ordering form, to show the form's icons. Google receives the visitor's IP address and browser details.

Terms of service: https://developers.google.com/terms
Privacy policy: https://policies.google.com/privacy


== Changelog ==

= 2.5.0 =
* New: Material-Based Pricing. When enabled in Oaks Dumpster Preferences, customers choose a material before container size, and sizes, availability and pricing follow that material. A material with no price sheets of its own uses the price sheets without a material. The selected material is sent with the order.
* Sites that enable Material-Based Pricing in Oaks Dumpster must run this version or later; earlier versions do not filter price sheets by material.
* New: with several yards (multiple map centers), distance and pricing use the nearest yard, and the yard is sent with the order.
* Checkout re-validates the quoted material, price sheet and container size, and the Review step and the order are tied to the browser tab that received the quote.
* The requested date is checked against the earliest booking date on the server, not only in the date picker.
* After a declined card, customers can go back to payment and try again without re-entering their details. With the matching Oaks Dumpster update, the retry reuses the same customer record when the billing email matches; without it, a retry still works but creates a new customer.
* The Thank You page is only used for placed orders; a failed order stays on the form so the customer can retry. Thank You page links are URL-encoded.
* The Order button is disabled while the order is sent. If Oaks Dumpster does not answer, customers are told the order could not be confirmed instead of being invited to submit it again.
* The Review step no longer shows the card security code (CVV), and shows customer details as plain text.
* Refreshed ordering form: rounded fields and buttons, visible focus outlines, labels linked to their fields, and a five-step progress bar.
* Payment and billing fields support browser autofill; phones show a number pad for the card number and CVV.
* Redesigned order summaries, CVV help popup (now fits small screens) and confirmation screen.
* Plugin CSS and JavaScript are versioned by file so browsers load updated files after an upgrade.
* Fix: the form now appears where the shortcode is placed, and loads in page builders and block themes.
* Fix: a connection problem with Oaks Dumpster or Google shows an error message instead of stopping with a server error.
* Fix: job addresses are sent to Google with their commas intact.
* Fix: availability table stays visible when the selected date is unavailable; billing and payment state selections are kept when pricing is requested again (Back, Review EDIT).
* Fix: the date picker counts from the site's local date. With the matching Oaks Dumpster update, the earliest booking date and cut-off time use the site's local time.
* PHP sessions are only started for the ordering form requests, not on every page of the site.
* Admin debug panel (Pricing Query JSON Response) is only shown to administrators, and only when debug mode is on.
* Settings: the saved password is no longer printed into the settings page; leave it blank to keep it.
* New setting: Server: Google API Key, used for the server-side Google calls (geocoding, distance). Leave blank to use the Google API Key. Setting it lets you restrict the Google API Key to the site's domain.
* New: optional Txn Class field on step 1 (Settings: Hide, Show or Required). Needs the matching Oaks Dumpster update; without it the field stays hidden.
* Requires PHP 7.0 and WordPress 5.3.
