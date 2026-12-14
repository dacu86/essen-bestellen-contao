-- Testdaten: eine Website mit einer Seite je Betriebsart und eine eigenständig gepflegte Speisekarte.
SET NAMES utf8mb4;
DELETE FROM tl_ebsk_dish; DELETE FROM tl_ebsk_category; DELETE FROM tl_ebsk_menu;
DELETE FROM tl_content WHERE type LIKE 'ebsk_%'; DELETE FROM tl_article; DELETE FROM tl_page; DELETE FROM tl_layout; DELETE FROM tl_theme;
INSERT INTO tl_theme (id, tstamp, name, author) VALUES (1, UNIX_TIMESTAMP(), 'Test', 'Test');
INSERT INTO tl_layout (id, pid, tstamp, name, `rows`, cols, modules, template, type) VALUES (1, 1, UNIX_TIMESTAMP(), 'Standard', '1rw', '1cl', 'a:1:{i:0;a:3:{s:3:"mod";s:1:"0";s:3:"col";s:4:"main";s:6:"enable";s:1:"1";}}', 'fe_page', 'default');
INSERT INTO tl_page (id, pid, sorting, tstamp, title, alias, type, language, fallback, includeLayout, layout, published, dns, useSSL) VALUES
 (1, 0, 128, UNIX_TIMESTAMP(), 'Testrestaurant', 'testrestaurant', 'root', 'de', 1, 1, 1, 1, '', 0),
 (2, 1, 128, UNIX_TIMESTAMP(), 'Karte eigenständig', 'index', 'regular', '', 0, 0, 0, 1, '', 0),
 (3, 1, 256, UNIX_TIMESTAMP(), 'Karte verbunden', 'verbunden', 'regular', '', 0, 0, 0, 1, '', 0);
INSERT INTO tl_article (id, pid, sorting, tstamp, title, alias, inColumn, published) VALUES (1, 2, 128, UNIX_TIMESTAMP(), 'Karte', 'karte', 'main', 1), (2, 3, 128, UNIX_TIMESTAMP(), 'Verbunden', 'verbunden', 'main', 1);
INSERT INTO tl_ebsk_menu (id, tstamp, title, mode, name, phone, street, zip, city, orderUrl, hoursMo, hoursDi, hoursMi, hoursDo, hoursFr, hoursSa, hoursSo, special, schemaOrg, color) VALUES
 (1, UNIX_TIMESTAMP(), 'Trattoria Test', 'local', '', '07247 000000', 'Musterstraße 12', '76351', 'Linkenheim', 'https://essen-bestellen.com/trattoria-test', '', '11:30-14:30, 17-22', '11:30-14:30, 17-22', '17-22', '17-23', '17-1', '11:30-21', '24.12.2099: 11-14\n25.12.2099: geschlossen', 1, ''),
 (2, UNIX_TIMESTAMP(), 'Von der Plattform', 'connected', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, 1, '');
INSERT INTO tl_ebsk_category (id, pid, sorting, tstamp, title, published) VALUES (1, 1, 128, UNIX_TIMESTAMP(), 'Pizza', 1), (2, 1, 256, UNIX_TIMESTAMP(), 'Pasta', 1), (3, 1, 384, UNIX_TIMESTAMP(), 'Getränke', 1), (4, 1, 512, UNIX_TIMESTAMP(), 'Versteckt', 0);
INSERT INTO tl_ebsk_dish (id, pid, sorting, tstamp, title, price, description, variants, allergens, additives, notes, labels, soldout, published) VALUES
 (1, 1, 128, UNIX_TIMESTAMP(), 'Margherita', 0, 'Tomaten, Mozzarella, Basilikum', 'Klein (26 cm) = 8,50\nGroß (32 cm) = 10,50', 'a:2:{i:0;s:6:"Gluten";i:1;s:5:"Milch";}', NULL, '', 'a:1:{i:0;s:11:"vegetarisch";}', '', 1),
 (2, 1, 256, UNIX_TIMESTAMP(), 'Diavola', 1150, 'Tomaten, Mozzarella, scharfe Salami, Peperoni', NULL, 'a:2:{i:0;s:6:"Gluten";i:1;s:5:"Milch";}', 'a:1:{i:0;s:19:"Konservierungsstoff";}', '', 'a:1:{i:0;s:6:"scharf";}', DATE_FORMAT(NOW(), '%Y-%m-%d'), 1),
 (3, 1, 384, UNIX_TIMESTAMP(), 'Marinara &lt;script&gt;alert(1)&lt;/script&gt;', 790, 'Tomaten, Knoblauch, Oregano &amp; &#34;Olivenöl&#34;', NULL, 'a:1:{i:0;s:6:"Gluten";}', NULL, 'kann Spuren von Nüssen enthalten', 'a:1:{i:0;s:5:"vegan";}', '', 1),
 (4, 2, 128, UNIX_TIMESTAMP(), 'Spaghetti Carbonara', 1290, 'Guanciale, Ei, Pecorino', NULL, 'a:3:{i:0;s:6:"Gluten";i:1;s:4:"Eier";i:2;s:5:"Milch";}', NULL, '', NULL, '', 1),
 (5, 3, 128, UNIX_TIMESTAMP(), 'Cola 0,33 l', 290, '', NULL, NULL, 'a:2:{i:0;s:9:"Farbstoff";i:1;s:13:"koffeinhaltig";}', '', NULL, '', 1),
 (6, 3, 256, UNIX_TIMESTAMP(), 'Unveröffentlicht', 100, '', NULL, NULL, NULL, '', NULL, '', 0),
 (7, 4, 128, UNIX_TIMESTAMP(), 'In versteckter Kategorie', 100, '', NULL, NULL, NULL, '', NULL, '', 1);
INSERT INTO tl_content (pid, ptable, sorting, tstamp, type, headline, ebskMenu, ebskOptions, ebskStatus, ebskText, ebskFloating, ebskCount) VALUES
 (1, 'tl_article', 128, UNIX_TIMESTAMP(), 'ebsk_hours', 'a:2:{s:4:"unit";s:2:"h2";s:5:"value";s:15:"Öffnungszeiten";}', 1, '', 1, '', 0, 5),
 (1, 'tl_article', 256, UNIX_TIMESTAMP(), 'ebsk_menu', 'a:2:{s:4:"unit";s:2:"h2";s:5:"value";s:11:"Speisekarte";}', 1, 'a:5:{i:0;s:6:"images";i:1;s:6:"filter";i:2;s:10:"navigation";i:3;s:9:"allergens";i:4;s:6:"button";}', 1, '', 0, 5),
 (1, 'tl_article', 384, UNIX_TIMESTAMP(), 'ebsk_button', '', 1, '', 1, 'Jetzt bestellen', 1, 5),
 (1, 'tl_article', 512, UNIX_TIMESTAMP(), 'ebsk_reviews', '', 1, '', 1, '', 0, 5),
 (2, 'tl_article', 128, UNIX_TIMESTAMP(), 'ebsk_hours', '', 2, '', 1, '', 0, 5),
 (2, 'tl_article', 256, UNIX_TIMESTAMP(), 'ebsk_menu', '', 2, 'a:5:{i:0;s:6:"images";i:1;s:6:"filter";i:2;s:10:"navigation";i:3;s:9:"allergens";i:4;s:6:"button";}', 1, '', 0, 5),
 (2, 'tl_article', 384, UNIX_TIMESTAMP(), 'ebsk_button', '', 2, '', 1, '', 0, 5),
 (2, 'tl_article', 512, UNIX_TIMESTAMP(), 'ebsk_reviews', '', 2, '', 1, '', 0, 3);
