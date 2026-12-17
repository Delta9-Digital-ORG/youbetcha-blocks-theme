<!-- capability: edit_products -->
# How to update product data, step by step

Each task below gives the admin screen to open, numbered steps, a screenshot of the screen with the
fields marked in pink, and a screenshot of where the change shows on the site.

**About the links.** Each "Link:" opens that screen on this site. The examples use Blackberry
Lemon.

**Rule of thumb.** A fact about one product is changed on that product (Part A). A fact shared by
several products, such as what Ashwagandha does or the Dairy Free icon, is changed once on its own
screen, and every product that uses it updates (Part B).

## Contents

- [Part A: on a product](#part-a-on-a-product)
  - [A1. Open a product](#a1-open-a-product)
  - [A2. Find your way around the product screen](#a2-find-your-way-around-the-product-screen)
  - [A3. Package colour and Accent colour](#a3-package-colour-and-accent-colour)
  - [A4. Type line and Flavor picker label](#a4-type-line-and-flavor-picker-label)
  - [A5. Strength (Active ingredients)](#a5-strength-active-ingredients)
  - [A6. The Experience (Benefits)](#a6-the-experience-benefits)
  - [A7. Serving size, servings, other ingredients, suggested use](#a7-serving-size-servings-other-ingredients-suggested-use)
  - [A8. Nutrition facts](#a8-nutrition-facts)
  - [A9. Description](#a9-description)
  - [A10. Pack sizes and prices](#a10-pack-sizes-and-prices)
  - [A11. Card chips](#a11-card-chips)
  - [A12. Moods and feelings](#a12-moods-and-feelings)
  - [A13. Ingredients](#a13-ingredients)
  - [A14. Claims](#a14-claims)
  - [A15. Category](#a15-category)
  - [A16. Shop by Need (Tags)](#a16-shop-by-need-tags)
  - [A17. Badge](#a17-badge)
  - [A18. Images](#a18-images)
- [Part B: shared screens (change once, every product updates)](#part-b-shared-screens-change-once-every-product-updates)
  - [B1. Where the shared screens are](#b1-where-the-shared-screens-are)
  - [B2. Add or edit an ingredient](#b2-add-or-edit-an-ingredient)
  - [B3. Change what a cannabinoid does (Strength benefit lines)](#b3-change-what-a-cannabinoid-does-strength-benefit-lines)
  - [B4. Rename, add or reorder moods and feelings](#b4-rename-add-or-reorder-moods-and-feelings)
  - [B5. Change a claim's name, icon or order](#b5-change-a-claims-name-icon-or-order)
  - [B6. Add a Shop by Need tag](#b6-add-a-shop-by-need-tag)
- [Part C: new product checklist](#part-c-new-product-checklist)
- [Part D: copy, hide or remove](#part-d-copy-hide-or-remove)
  - [D1. Copy a product to start a new one](#d1-copy-a-product-to-start-a-new-one)
  - [D2. Take a product off the site](#d2-take-a-product-off-the-site)
  - [D3. Take one value off one product](#d3-take-one-value-off-one-product)
  - [D4. Delete an ingredient, claim, tag or badge](#d4-delete-an-ingredient-claim-tag-or-badge)
  - [D5. Delete a mood or feeling](#d5-delete-a-mood-or-feeling)
  - [D6. Retire a strength](#d6-retire-a-strength)
  - [D7. Send an old address to a new page (redirect)](#d7-send-an-old-address-to-a-new-page-redirect)

---

## Part A: on a product

### A1. Open a product

Link: [Products → All Products](wp-admin/edit.php?post_type=product)

1. In the admin menu, click **Products**.
2. Click the product name, for example **Blackberry Lemon**.

![Product list](img/a01-open-product.webp)

### A2. Find your way around the product screen

Link: [Blackberry Lemon](wp-admin/post.php?post=584&action=edit)

The product screen has three areas:

1. **Meta Boxes**, at the bottom of the screen, hold the product fields. If you see only a bar
   labelled "Meta Boxes", click it to open it. Inside, the **Product data** box has a **Product
   details** tab with most of the fields in this guide.
2. **The sidebar on the right** has the panels for Moods, Ingredients, Claims, Categories, Tags
   and Badges. If the sidebar is hidden, click the square icon next to **Save** at the top right.
3. **Save** stores every change on the screen. Nothing shows on the site until you click it.

![Product editor layout](img/a02-editor-layout.webp)

### A3. Package colour and Accent colour

1. Open the product, then open **Meta Boxes → Product data → Product details**.
2. Next to **Package colour**, click **Select Color**.
3. Click one of the brand swatches, or type a hex code such as `#8F4FA0`.
4. Do the same for **Accent colour**.
5. Click **Save**.

![Colour fields](img/a03-colours.webp)

![Colour picker with brand swatches](img/a04-colour-picker.webp)

**Where it shows.** Package colour is the card background, the product page background and the
flavor picker card. Accent colour is the product name, the type line, the mood label, the dose line
and the chips on the card, and the text on the product page.

![Card colours](img/f01-card-colours.webp)

### A4. Type line and Flavor picker label

1. Open **Meta Boxes → Product data → Product details**.
2. **Type line**: type the line printed under the name, for example `Sparkling Water` or
   `Herbal Tea`.
3. **Flavor picker label**: leave it empty to use the product name. Fill it in only when two products
   would otherwise look the same in the picker, as with the three Strawberry & Watermelon gummies.
4. Click **Save**.

![Type line and flavor picker label](img/a05-type-line-label.webp)

**Where it shows.** The type line is under the name on the card (see the A3 card screenshot). The
flavor picker label is the name on this product's card in the flavor picker on every product page
in the same category.

![Flavor picker on the product page](img/f03-product-top.webp)

### A5. Strength (Active ingredients)

One row for each cannabinoid, as printed on the label. These rows drive the round badge, the dose
line, the Cana Facts list and the Strength menu and pages.

1. Open **Meta Boxes → Product data → Product details** and scroll to **Active ingredients**.
2. **Amounts are**: choose **Per serving** or **Per container**, matching the label.
3. To **change** an amount, edit the **Amount** box on that row (for example `5mg` to `10mg`).
4. To **add** a cannabinoid, click **+ Add ingredient**, then type the name (`CBG`) and the amount
   (`10mg`).
5. To **remove** one, click the **×** at the end of its row.
6. Click **Save**.

You never need to create a strength by hand. If you type a strength that does not exist yet, for
example `2mg CBC`, the site creates it, its page and its menu entry when you save.

![Active ingredients rows](img/a06-active-ingredients.webp)

**Where it shows.** On the card, the round badge (the THC row and the "Per Container" words) and
the dose line on hover:

![Card on hover](img/f02-card-hover.webp)

On the product page, the **Cana Facts** list. The benefit lines under each cannabinoid come from
Products → Strengths (see [B3](#b3-change-what-a-cannabinoid-does-strength-benefit-lines)):

![Facts lists on the product page](img/f06-facts-lists.webp)

It also adds the product to that strength in the Shop menu, and to the strength's page:

![Strength page](img/f10-strength-page.webp)

### A6. The Experience (Benefits)

1. Open **Meta Boxes → Product data → Product details**.
2. In **Benefits**, type each benefit on its own line.
3. Click **Save**.

![Benefits field](img/a07-benefits.webp)

**Where it shows.** The **The Experience** tab on the product page, one paragraph per line.

![The Experience tab](img/f04-experience-tab.webp)

### A7. Serving size, servings, other ingredients, suggested use

1. Open **Meta Boxes → Product data → Product details**.
2. Edit **Serving Size**, **Servings Per Container**, **Other Ingredients** or **Suggested Use**.
   Type the text as printed on the label.
3. Click **Save**.

![Label text fields](img/a08-label-text.webp)

**Where it shows.** The facts section lower on the product page, each under its own heading.

![Label text on the product page](img/f07a-label-text.webp)

### A8. Nutrition facts

1. Open **Meta Boxes → Product data → Product details** and scroll to the nutrition lines.
2. Type each line as printed on the label, for example `0g (0%)`. Leave a line blank to hide it.
3. Click **Save**.

![Nutrition fields](img/a09-nutrition.webp)

**Where it shows.** The **Nutritional facts** tab on the product page. Calories and Total Sugars
also show at the top of the card on hover (see the A5 card screenshot).

![Nutritional facts tab](img/f05-nutrition-tab.webp)

### A9. Description

1. Open the product and scroll to the **Product short description** box. You can also click
   **Edit excerpt** in the sidebar.
2. Edit the text. Links, such as the link to the product's CoA, are kept.
3. Click **Save**.

![Short description box](img/a10-short-description.webp)

**Where it shows.** The **Description** tab on the product page (see the A4 product page
screenshot).

### A10. Pack sizes and prices

1. Open **Meta Boxes** and find the **Pack Options** box.
2. Each row is one choice in the size picker:
   - **Label**: what the shopper sees, for example `12 Pack`.
   - **Quantity**: how many base units (single 4-packs) it is, for example `3`.
   - **Price ($)**: the total for that choice, for example `58`.
3. **+ Add Pack Option** adds a row. **×** removes one. Remove every row to hide the picker.
4. Click **Save**.

![Pack options](img/a11-pack-options.webp)

**Where it shows.** The size picker on the card and on the product page (see the A4 product page
screenshot).

### A11. Card chips

You usually leave this box empty. The card then shows the feelings ticked under Moods, up to four.

1. Open **Meta Boxes** and find **Card chips**.
2. To override the feelings, click **+ Add Benefit** and type one chip per row, up to four.
3. To go back to the ticked feelings, remove every row.
4. Click **Save**.

![Card chips box](img/a12-card-chips.webp)

**Where it shows.** The small pills near the bottom of the card on hover (see the A5 card
screenshot).

### A12. Moods and feelings

1. In the sidebar, open the **Moods** panel.
2. Tick the feelings that fit, for example **Sleep**, **Calm** and **Relax**. When you save, the mood
   above them (Nighttime) is ticked for you.
3. Leave **Select the primary Mood** set to the mood (Nighttime, Daytime or Anytime). Yoast SEO adds
   this dropdown and uses it for breadcrumbs.
4. Click **Save**.

To add a feeling that does not exist yet, use Products → Moods (see
[B4](#b4-rename-add-or-reorder-moods-and-feelings)) so you can choose which mood it sits under.

![Moods panel](img/a13-moods.webp)

**Where it shows.** The mood label on the card and on the product page, the chips on the card,
"Night Time" on the flavor picker card, the mood prefix on order line items, the mood and feeling
pages, and the Shop menu.

![Mood page](img/f09-mood-page.webp)

### A13. Ingredients

1. In the sidebar, open the **Ingredients** panel.
2. Tick each ingredient in the product. Untick any it no longer has.
3. To create a new ingredient, use Products → Ingredients (see
   [B2](#b2-add-or-edit-an-ingredient)) so you can give it an icon and benefit lines. You can also
   click **Add New Ingredient** here and fill those in later.
4. Click **Save**.

![Ingredients panel](img/a14-ingredients.webp)

**Where it shows.** The icons on the card (see the A5 card screenshot) and the Ingredients list on
the product page, with each ingredient's benefit lines (see the A5 facts screenshot).

### A14. Claims

1. In the sidebar, open the **Claims** panel.
2. Tick each claim that applies. Today every product has **Cruelty Free**, **Dairy Free**,
   **Gluten Free**, **Grown in Minnesota** and **USDA-Certified Organic Soil**.
3. Some claims come from an ingredient and need no tick. Ashwagandha and Maca add Herbal
   Adaptogen; Chaga, Cordyceps, Lions Mane and Reishi add Functional Mushroom.
4. Click **Save**.

![Claims panel](img/a15-claims.webp)

**Where it shows.** The icon row under Other Ingredients in the Description card on the product
page, two icons to a row, in the order set on Products → Claims ([B5](#b5-change-a-claims-name-icon-or-order)).

![Claims row](img/f07b-claims-row.webp)

### A15. Category

1. In the sidebar, open the **Categories** panel.
2. Tick **THC Drinks** or **THC Gummies**. Nothing else goes here: moods, strengths and needs have
   their own panels.
3. Click **Save**.

![Categories panel](img/a16-categories.webp)

**Where it shows.** It decides which shop page lists the product, which products appear together in
the flavor picker, and whether the card draws a can or a pouch outline.

### A16. Shop by Need (Tags)

1. In the sidebar, open the **Tags** panel.
2. Type the need, for example `Soothes Everyday Discomfort`, and press Enter. Choose the existing tag
   from the suggestions so you don't create a duplicate.
3. Click **Save**.

![Tags panel](img/a17-tags.webp)

**Where it shows.** The **Shop by Need** column in the Shop menu, and the tag's page.

![Shop by Need page](img/f11-tag-page.webp)

### A17. Badge

1. In the sidebar, open the **Badges** panel.
2. Tick a badge such as **Best Seller** or **New**, or untick it to remove it.
3. Click **Save**.

![Badges panel](img/a18-badges.webp)

**Where it shows.** The pill above the product name on the card. Sold Out is added automatically
when the product is out of stock.

### A18. Images

1. **Main image.** In the sidebar, click the image at the top of the **Product** tab, then choose or
   upload a new one.
2. **Gallery.** In **Meta Boxes**, find **Product gallery** and click **Add product gallery
   images**. Drag the images to reorder them.
3. Click **Save**.

![Main product image](img/a19-product-image.webp)

![Product gallery](img/a19b-gallery.webp)

**Where it shows.** The main image is the can or pouch on the card and on the product page. Gallery
images appear lower on the product page.

---

## Part B: shared screens (change once, every product updates)

### B1. Where the shared screens are

All of them are under **Products** in the admin menu.

| Menu item | Link |
| --- | --- |
| Moods | [Products → Moods](wp-admin/edit-tags.php?taxonomy=product_mood&post_type=product) |
| Strengths | [Products → Strengths](wp-admin/edit-tags.php?taxonomy=product_cannabinoid&post_type=product) |
| Ingredients | [Products → Ingredients](wp-admin/edit-tags.php?taxonomy=product_ingredient&post_type=product) |
| Claims | [Products → Claims](wp-admin/edit-tags.php?taxonomy=product_claim&post_type=product) |
| Tags (Shop by Need) | [Products → Tags](wp-admin/edit-tags.php?taxonomy=product_tag&post_type=product) |

![Products menu](img/b01-products-menu.webp)

### B2. Add or edit an ingredient

Link: [Products → Ingredients](wp-admin/edit-tags.php?taxonomy=product_ingredient&post_type=product)

1. To **add** one, fill in **Add New Ingredient** on the left. To **edit** one, click its name in
   the list.
2. **Name**: as it should read on the site, for example `Ashwagandha`.
3. **Icon**: click **Choose icon**, then upload an SVG or pick one from the **Media Library** tab,
   and click **Select**. SVG works best.
4. **Adds claim** (optional): choose a claim that every product with this ingredient should show,
   for example **Herbal Adaptogen**.
5. **Benefit lines**: one per line, for example `Calms the Mind and Body`.
6. Click **Add New Ingredient** or **Update**.
7. Tick the ingredient on each product that contains it ([A13](#a13-ingredients)).

![Ingredients list](img/b02-ingredients-list.webp)

![Edit ingredient](img/b03-ingredient-edit.webp)

![Choose icon](img/b04-icon-picker.webp)

**Where it shows.** The name and icon on the card of every product with this ingredient, the
ingredient's benefit lines in the Ingredients list on the product page (see the A5 facts
screenshot), and the added claim in the claims row.

### B3. Change what a cannabinoid does (Strength benefit lines)

Link: [Products → Strengths](wp-admin/edit-tags.php?taxonomy=product_cannabinoid&post_type=product)

The amounts (5mg THC, 10mg CBD and so on) build themselves from the product rows
([A5](#a5-strength-active-ingredients)). Don't add them here.

1. Click **THC**, **CBD**, **CBG** or **CBN**.
2. In **Benefit lines**, type one benefit per line.
3. Click **Update**.
4. **To change the order of the Strength list in the Shop menu**, go back to the list and drag the
   rows.

![Strengths list](img/b05-strengths-list.webp)

![Edit THC](img/b06-strength-edit.webp)

**Where it shows.** Under that cannabinoid in the Cana Facts list on every product that contains it
(see the A5 facts screenshot), and in the Strength column of the Shop menu (see B4).

### B4. Rename, add or reorder moods and feelings

Link: [Products → Moods](wp-admin/edit-tags.php?taxonomy=product_mood&post_type=product)

**Rename a mood or feeling**

1. Click its name in the list.
2. Change **Name**. **Leave the Slug alone**: it is the page address, and changing it breaks
   links unless a redirect is added.
3. Click **Update**. The new name shows everywhere at once.

**Add a feeling**

1. Fill in **Add New Mood** on the left: **Name** (for example `Focus`), and **Parent Mood** set to
   the mood it belongs under (for example **Daytime**).
2. Click **Add New Mood**.
3. Tick it on the products that fit ([A12](#a12-moods-and-feelings)). It appears in the menu once a
   product has it.

**Reorder**

1. Drag the rows in the list. The order is saved as you drop.

![Moods list](img/b07-moods-list.webp)

![Edit a mood](img/b08-mood-edit.webp)

**Where it shows.** The mood columns in the Shop menu (in drag order, only feelings with products),
the mood label on cards and product pages, and the mood and feeling pages.

![Shop menu](img/f08-mega-menu.webp)

### B5. Change a claim's name, icon or order

Link: [Products → Claims](wp-admin/edit-tags.php?taxonomy=product_claim&post_type=product)

1. Click the claim, for example **Dairy Free**. To add a new claim, fill in **Add New Claim** on
   the left instead.
2. Change **Name** if needed.
3. **Icon**: click **Choose icon**, then pick or upload an SVG and click **Select**.
4. Click **Update** (or **Add New Claim**).
5. A new claim shows on a product once it is ticked there ([A14](#a14-claims)), or once an
   ingredient adds it ([B2](#b2-add-or-edit-an-ingredient)).
6. **To change the order of the icons**, drag the rows in the list. The order is saved as you drop,
   and every product page follows it. Grown in Minnesota is first.

**Icon files.** Use black line art on a see-through background, inside a circle, like the icons
already on the site. Ask the designer for an SVG without a white fill. The product page paints the
black in the brand green, so every icon matches Grown in Minnesota. The site keeps each icon's
styling to itself, so a new file cannot change the look of the others.

**Grown in Minnesota has no label under it**, because its badge already spells out the name. The
site hides that label by the claim's slug, `grown-in-minnesota`. You can change the claim's **Name**
safely, but leave its **Slug** as it is, or the label comes back. If a new icon also spells out its
own name, ask your developer to hide its label the same way.

![Claims list](img/b09-claims-list.webp)

![Edit a claim](img/b10-claim-edit.webp)

**Where it shows.** The claims row on every product page that has the claim (see the A14
screenshot).

### B6. Add a Shop by Need tag

Link: [Products → Tags](wp-admin/edit-tags.php?taxonomy=product_tag&post_type=product)

1. In **Add new tag**, type the name of the need, for example `Body Reset`.
2. Click **Add new tag**.
3. Add the tag to the products that fit ([A16](#a16-shop-by-need-tags)). It appears under Shop by
   Need in the menu once a product has it.

![Tags](img/b11-tags.webp)

---

## Part C: new product checklist

A new product needs no code change and no menu edit. Work down the list, then click **Save** once.

1. **Products → Add New Product.** Type the product name.
2. **Price**: Product data → General tab.
3. **Main image** and **gallery** ([A18](#a18-images)).
4. **Product details tab**:
   - Package colour and Accent colour ([A3](#a3-package-colour-and-accent-colour))
   - Type line ([A4](#a4-type-line-and-flavor-picker-label))
   - Amounts are + one row per cannabinoid ([A5](#a5-strength-active-ingredients))
   - Benefits ([A6](#a6-the-experience-benefits))
   - Serving size, servings, other ingredients, suggested use ([A7](#a7-serving-size-servings-other-ingredients-suggested-use))
   - Nutrition lines ([A8](#a8-nutrition-facts))
5. **Product short description** ([A9](#a9-description)).
6. **Pack Options** ([A10](#a10-pack-sizes-and-prices)).
7. **Sidebar**: Moods ([A12](#a12-moods-and-feelings)), Ingredients ([A13](#a13-ingredients)),
   Claims ([A14](#a14-claims)), Category ([A15](#a15-category)), and if needed Tags
   ([A16](#a16-shop-by-need-tags)) and Badges ([A17](#a17-badge)).
8. If an ingredient is new, add it first with its icon and benefit lines
   ([B2](#b2-add-or-edit-an-ingredient)).
9. **Save**, then open the product page and the category page and check the card, the flavor picker
   and the facts section.

The card, product page, flavor picker, mood pages, strength pages and Shop menu all pick the product
up on save.

---

## Part D: copy, hide or remove

**Before you delete anything.** A product goes to the Trash and can be restored for 30 days. A
deleted ingredient, claim, tag, badge, mood or strength is gone at once: there is no Trash for
them, and it comes off every product that had it. When in doubt, untick it on the products instead
(D3) and delete it later.

### D1. Copy a product to start a new one

Link: [Products → All Products](wp-admin/edit.php?post_type=product)

1. Point at the product to copy. Links appear under its name.
2. Click **Duplicate**.
3. A draft opens, named like the original with **(Copy)** at the end. Every field, colour, strength
   row, pack option, mood, ingredient, claim, category, tag and image is copied. The badge is not:
   tick one if the new product needs it ([A17](#a17-badge)).
4. Change the name and everything that differs, working down the [Part C](#part-c-new-product-checklist)
   list.
5. Check the **SKU** (Product data → Inventory). The copy gets the original's SKU with `-1` added.
6. Click **Publish**. The page address is made from the new name.

![Duplicate a product](img/d01-product-row-actions.webp)

**Where it shows.** Nowhere until you publish: the copy is a draft.

### D2. Take a product off the site

Pick the one that fits:

| You want | Do this | What visitors see |
| --- | --- | --- |
| It can't be bought for now, but stays listed | Product data → Inventory → **Stock status: Out of stock** | The card shows Sold Out and its title struck through |
| It is hidden but kept, to come back later | Set **Status** to **Draft** (Quick Edit, or the product screen) | Gone from the shop, menus and search; its address shows "page not found" |
| It is gone for good | **Trash** (under the name in the list) | As Draft. Restore it from the Trash within 30 days |

Quick Edit, for stock and status without opening the product:

1. In the product list, point at the product and click **Quick Edit**.
2. Change **Status** or **In stock?**.
3. Click **Update**.

![Quick Edit](img/d02-quick-edit.webp)

To bring back a trashed product: click **Trash** above the list, point at the product, click
**Restore**. It comes back as a draft; publish it again.

![Restore from the Trash](img/d03-trash-restore.webp)

Past orders keep the product's name and price either way, so order history is not affected.

**Then:** a hidden or trashed product's address stops working. If it was linked from a page, an
email or an ad, send it to the category page ([D7](#d7-send-an-old-address-to-a-new-page-redirect)).

### D3. Take one value off one product

These only change the one product. Click **Update** afterwards.

| Value | How to take it off |
| --- | --- |
| A strength row, pack option or card chip | The **×** at the end of its row ([A5](#a5-strength-active-ingredients), [A10](#a10-pack-sizes-and-prices), [A11](#a11-card-chips)) |
| A Benefits, Other ingredients, Suggested use or nutrition line | Clear or change the text ([A6](#a6-the-experience-benefits)–[A8](#a8-nutrition-facts)) |
| A mood, ingredient, claim, category or badge | Untick it in the sidebar ([A12](#a12-moods-and-feelings)–[A15](#a15-category), [A17](#a17-badge)) |
| A tag | The **×** on the tag in the Tags panel ([A16](#a16-shop-by-need-tags)) |
| A gallery image | Point at it in Product gallery and click the **×** ([A18](#a18-images)) |

A claim that an ingredient adds can't be unticked on the product. Untick the ingredient, or remove
the claim from that ingredient ([B2](#b2-add-or-edit-an-ingredient)).

### D4. Delete an ingredient, claim, tag or badge

Links: [Ingredients](wp-admin/edit-tags.php?taxonomy=product_ingredient&post_type=product),
[Claims](wp-admin/edit-tags.php?taxonomy=product_claim&post_type=product),
[Tags](wp-admin/edit-tags.php?taxonomy=product_tag&post_type=product),
[Badges](wp-admin/edit-tags.php?taxonomy=product_badge&post_type=product)

1. Check the **Count** column: it is the number of products that have it. Click the number to see
   which.
2. Point at the row and click **Delete**, then **OK**. Or open it and click **Delete** at the bottom.

![Delete an ingredient](img/d04-term-delete.webp)

What happens on every product that had it:

| Deleted | Result |
| --- | --- |
| Ingredient | Its name, icon and benefit lines go from the card and the product page. If it added a claim, that claim goes too unless it is ticked on the product. The **Other ingredients** text is separate: edit it on each product ([A7](#a7-serving-size-servings-other-ingredients-suggested-use)) |
| Claim | Its icon goes from every product page. Ingredients that added it stop adding it |
| Tag | It leaves Shop by Need in the menu. Its page stops working ([D7](#d7-send-an-old-address-to-a-new-page-redirect)) |
| Badge | The pill goes from every card. Sold Out and Price Drop are automatic and can't be deleted |

Leave **Categories** (THC Drinks, THC Gummies) alone: the shop pages and their layouts hang on
them. Ask your developer before renaming or deleting one.

### D5. Delete a mood or feeling

Link: [Products → Moods](wp-admin/edit-tags.php?taxonomy=product_mood&post_type=product)

- **A feeling** (Calm, Sleep, Social Buzz, ...): delete it as in D4. It comes off every product
  and out of the Shop menu. Its page stops working ([D7](#d7-send-an-old-address-to-a-new-page-redirect)).
- **A mood** (Daytime, Nighttime, Anytime): first move each of its feelings under another mood
  (open the feeling, change **Parent**, **Update**) or delete them. A feeling left behind moves up
  to the top level and shows in the menu as if it were a mood. Then delete the mood. Products that
  had only that mood lose their Day/Night band until you tick another mood.

### D6. Retire a strength

Don't delete a strength on the Strengths screen while products still use it. It doesn't come off
them: their strength rows still name it, and the next time one of them is saved it is created
again. A cannabinoid created again has no benefit lines.

To retire one, such as `5mg THC`:

1. On [Products → Strengths](wp-admin/edit-tags.php?taxonomy=product_cannabinoid&post_type=product),
   click the number in its **Count** column to list the products that have it.
2. On each product, remove or change that row ([A5](#a5-strength-active-ingredients)) and click
   **Update**.
3. The strength now has a Count of 0 and leaves the Shop menu by itself. You can delete it, or keep
   it for later.

Keep the cannabinoids themselves (THC, CBD, CBG, CBN): their benefit lines
([B3](#b3-change-what-a-cannabinoid-does-strength-benefit-lines)) are lost if one is deleted.

### D7. Send an old address to a new page (redirect)

Link: [Tools → Redirection](wp-admin/tools.php?page=redirection.php)

Use this after hiding or trashing a product, deleting a mood, feeling or tag, or changing a slug.

1. Scroll to **Add redirect** under the list (the **Add redirect** button at the top jumps there).
2. **Source URL**: the old address without the domain, for example
   `/product-category/mood/nighttime/sleep/`.
3. **Target URL**: where to send visitors, for example `/product-category/mood/nighttime/`.
4. **Group**: choose **Redirections**.
5. Click **Add redirect**.
6. Open the old address in a private window to check that it lands on the new page.

![Add a redirect](img/d05-redirect.webp)

## Still set by hand

| Item | Where |
| --- | --- |
| Reviews block on the product page | Chosen per product, as a pattern in the product's content |
| Can or pouch outline shape | Follows the category. A third format needs a new outline drawing |
| Brand swatches in the colour picker | The theme's `package-*` colours |
