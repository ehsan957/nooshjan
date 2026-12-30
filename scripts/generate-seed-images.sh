#!/bin/bash
# Generates demo photography for the Nooshjan seeder (PNG into /tmp/gen).
# Prompts describe fictional people and generic Persian dishes.
set -u
OUT=/tmp/gen
mkdir -p "$OUT"
gen() { # name size prompt
  local name="$1" size="$2" prompt="$3"
  if [ -s "$OUT/$name.png" ]; then echo "skip $name"; return; fi
  for attempt in 1 2 3; do
    z-ai image -p "$prompt" -o "$OUT/$name.png" -s "$size" >/dev/null 2>&1 && [ -s "$OUT/$name.png" ] && { echo "ok $name"; return; }
    sleep $((attempt * 3))
  done
  echo "FAIL $name"
}

FOOD="professional food photography, natural window light, warm tones, shallow depth of field, rustic wooden table, 45 degree view"
gen ghormeh 1024x1024 "A plate of Persian ghormeh sabzi, dark green herb stew with red beans and tender lamb, served beside saffron-striped white rice on a white ceramic plate, $FOOD"
gen ash-reshteh 1024x1024 "A bowl of Persian ash reshteh, thick herb and noodle soup topped with kashk whey, crispy fried mint and garlic, $FOOD"
gen fesenjan 1024x1024 "Persian fesenjan, glossy dark pomegranate walnut stew with chicken pieces, with a mound of saffron rice, $FOOD"
gen tahchin 1024x1024 "Persian tahchin, golden crispy saffron rice cake layered with chicken, cut into slices showing the layers, topped with barberries and pistachio slivers, $FOOD"
gen kuku-sabzi 1024x1024 "Persian kuku sabzi, golden green herb frittata cut into wedges, with fresh flatbread and tomatoes, $FOOD"
gen koobideh 1024x1024 "Two skewers of Persian koobideh kebab, juicy grilled minced beef, charred tomatoes and onions, on a bed of saffron buttered rice, $FOOD"
gen jujeh 1024x1024 "Persian jujeh kabab, saffron-marinated grilled chicken on the bone with charred lemon, served with rice and grilled tomato, $FOOD"
gen shirazi-salad 1024x1024 "Shirazi salad in a glass bowl, finely diced cucumber, tomato and red onion with fresh mint and a wedge of lime, $FOOD"
gen doogh 1024x1024 "A tall glass of Persian doogh, fizzy yogurt drink with ice cubes and fresh mint, rustic table, $FOOD"
gen kashke-bademjan 1024x1024 "Kashke bademjan, smoked eggplant dip with swirls of whey, crispy fried mint, garlic and walnuts in a ceramic bowl with warm flatbread, $FOOD"
gen kalam-polo 1024x1024 "Persian kalam polo, cabbage and herb rice with minced meat, toasted walnuts and fresh herbs on a large platter, $FOOD"
gen sholeh-zard 1024x1024 "Sholeh zard, saffron rice pudding dessert in small glass bowls decorated with almond slivers and cinnamon, $FOOD"
gen kookoo-sibzamini 1024x1024 "Persian kuku sibzamini, golden crispy potato patties stacked on a plate with fresh bread, $FOOD"
gen dami-gojeh 1024x1024 "Persian dami gojeh sabz, green plume rice with minced lamb and pistachio slivers on a white plate, $FOOD"
gen ghormeh-pot 1024x1024 "A copper pot of Persian ghormeh sabzi simmering on a home stove, steam rising, $FOOD"

for id in 2 3 4 5 6 7; do :; done
gen cook-2 1024x1024 "Warm natural-light portrait of a friendly Iranian woman in her fifties wearing a light headscarf and a linen apron, smiling gently, standing in a cozy home kitchen with copper pots, soft focus background, photorealistic"
gen cook-3 1024x1024 "Warm natural-light portrait of a cheerful Iranian woman in her thirties with a dark headscarf and a dark apron, smiling, in a modern home kitchen, soft focus background, photorealistic"
gen cook-4 1024x1024 "Warm natural-light portrait of an Iranian woman in her forties with a patterned headscarf and glasses, gentle smile, holding a bunch of fresh herbs in her kitchen, soft focus background, photorealistic"
gen cook-5 1024x1024 "Warm natural-light portrait of an Iranian woman in her forties with a white headscarf and green apron, smiling, in a bright kitchen with a bowl of citrus fruit, soft focus background, photorealistic"
gen cook-6 1024x1024 "Warm natural-light portrait of an older Iranian woman in her sixties with a dark headscarf and reading glasses, kind smile, in a traditional kitchen, soft focus background, photorealistic"
gen cook-7 1024x1024 "Warm natural-light portrait of a young Iranian woman in her thirties with a light brown headscarf, smiling, in a minimalist bright kitchen with fresh vegetables, soft focus background, photorealistic"

gen cover-2 1152x864 "Cozy traditional Iranian home kitchen counter with copper pots, bundles of fresh herbs, saffron and spices in small bowls, warm morning light, no people"
gen cover-3 1152x864 "Modern bright kitchen counter with a grill pan, saffron rice bowl, lemons and fresh herbs, warm evening light, no people"
gen cover-4 1152x864 "Rustic kitchen table with fresh spinach, dill, cilantro, eggs and a bowl of kashk, soft daylight, no people"
gen cover-5 1152x864 "Shirazi home kitchen table with oranges, pomegranates, fresh herbs, walnuts and a pot of rice, warm afternoon light, no people"
gen cover-6 1152x864 "Traditional Isfahani kitchen counter with a mortar, dried plums, saffron, cinnamon sticks and fresh bread, warm light, no people"
gen cover-7 1152x864 "Minimalist bright kitchen with green beans, tomatoes, a bowl of quinoa and olive oil, fresh and light, no people"

gen hero1 1440x720 "Overhead view of a Persian family dinner spread on a dark wooden table: saffron rice, bowls of herb stew, fresh herbs, flatbread, pickles and yogurt, warm golden light, the right third of the image is darker and empty for text, professional food photography"
gen hero2 1440x720 "Cozy home kitchen at dusk with a pot of stew simmering on a cast iron stove, steam rising, copper pots and hanging herbs, warm light, the right third of the image is darker and empty for text, cinematic photography"
gen promo1 1152x864 "Close-up of a copper pot with a lid on a rustic table, saffron threads and fresh herbs scattered, warm moody light, professional photography"

gen post-ghormeh 1024x1024 "Step-by-step cooking scene: frying a large bunch of chopped green herbs in a pan on a stove, glistening oil, a bowl of red kidney beans beside it, $FOOD"
gen post-tahchin 1024x1024 "A pot of tahchin being turned upside down onto a large plate revealing the golden crispy crust, $FOOD"
gen post-ash 1024x1024 "A large pot of ash reshteh being stirred with a wooden spoon, kashk and fried mint in small bowls nearby, $FOOD"
gen post-howto 1152x864 "A hand holding a smartphone showing a food delivery app over a warm kitchen table with a bowl of food and fresh herbs, natural light, lifestyle photography, screen not readable"
gen post-photo 1024x1024 "Smartphone on a small tripod photographing a plate of saffron rice and stew near a bright window, lifestyle photography, natural light"

# Additional dishes (second batch)
gen kolocheh 1024x1024 "Persian honey ginger cookies (kolocheh zanjabili), small round glazed cookies topped with chopped pistachios, arranged on a ceramic plate, $FOOD"
gen gheimeh 1024x1024 "Persian gheimeh stew, split yellow peas and diced lamb in a tomato saffron broth, topped with crispy fried potato sticks, served beside white rice, $FOOD"
gen tahchin-bademjan 1024x1024 "Persian eggplant tahchin, golden saffron rice cake layered with fried eggplant, cut into slices showing the layers, $FOOD"
gen bamieh 1024x1024 "Persian bamieh okra stew with lamb in a tomato and saffron sauce, served with steamed white rice, $FOOD"
gen ash-kashk 1024x1024 "Persian ash-e kashk, thick wheat and legume soup topped with swirls of kashk whey, crispy fried mint and garlic, $FOOD"
gen mast-moosir 1024x1024 "A bowl of Persian yogurt with dried shallots (mast moosir) sprinkled with dried mint, with torn fresh sangak bread and herbs beside it, $FOOD"
gen ash-kadoo 1024x1024 "Persian sweet pumpkin ash, smooth orange pumpkin soup garnished with kashk, fried mint and caramelized onions, $FOOD"
gen kuku-loobia 1024x1024 "Persian green bean kuku, herb frittata layered with green beans, cut into wedges, with fresh flatbread, $FOOD"
gen khoresht-aloo-esfahan 1024x1024 "Isfahani prune stew, lamb chunks with dried sour plums in a cinnamon tomato sauce, served with white rice, $FOOD"
gen polo-mahi 1024x1024 "Persian fish and rice, white rice with golden pan-fried fish fillets, fresh herbs and lemon wedges, $FOOD"
gen biryani 1024x1024 "Isfahan biryani, thin crisp flatbread topped with minced cinnamon lamb meat, served with fresh onion and dried lime, $FOOD"
gen mast-khiar 1024x1024 "Persian cucumber yogurt salad (mast-o-khiar) with walnuts and dried rose petals in a glass bowl, $FOOD"
gen estanboli 1024x1024 "Persian estanboli polo, tomato-flavored rice with soy protein and potato sticks in a pot, $FOOD"
gen khoresht-aloo-morgh 1024x1024 "Persian chicken and prune stew, chicken pieces with pitted prunes in a saffron sauce, served with rice, $FOOD"
gen loobia-sabz 1024x1024 "Persian green bean stew with minced beef in tomato sauce, served with saffron rice, $FOOD"
gen soup-jo 1024x1024 "Persian barley and mushroom soup (sup-e jo) with fresh herbs and lemon, in a white bowl, $FOOD"
gen sabzi-polo-mahi 1024x1024 "Persian herb rice (sabzi polo) with dill, cilantro and fenugreek, served with a fried fish fillet on a large platter, $FOOD"

echo DONE
