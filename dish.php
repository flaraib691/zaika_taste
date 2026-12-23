<?php
// dish.php - Dish Detail Page - 66 Dishes
$dishes = [
  1 => ["name"=>"Chicken Biryani","price"=>450,"img"=>"https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=800","desc"=>"Lahore ki famous spicy biryani, basmati rice, chicken, dahi aur special masalon se bani.","ingredients"=>"Basmati Rice, Chicken, Dahi, Pyaz, Hari Mirch, Zaika Special Masala","time"=>"25-30 min","rating"=>"4.9","category"=>"Lunch"],
  2 => ["name"=>"Chicken Karahi","price"=>950,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTHLFkpPf18RJsOs29z0XUXgKBNoNSeGkzjbroOj6vc5w&s=10","desc"=>"Desi ghee me bani karahi, fresh tamatar, adrak aur hari mirch ke sath.","ingredients"=>"Chicken, Tamatar, Adrak, Hari Mirch, Desi Ghee, Garam Masala","time"=>"30-35 min","rating"=>"4.8","category"=>"Lunch"],
  3 => ["name"=>"Seekh Kebab","price"=>650,"img"=>"https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=800","desc"=>"Smoky BBQ seekh kebab, mint chutney aur naan ke sath.","ingredients"=>"Keema, Pyaz, Dhania, Hari Mirch, BBQ Masala","time"=>"20 min","rating"=>"4.8","category"=>"Dinner"],
  4 => ["name"=>"Beef Nihari","price"=>650,"img"=>"https://media.istockphoto.com/id/1974911344/photo/nihari-or-beef-shank-stew-is-indian-beef-stew-with-large-chunks-of-beef-shanks-in-a-gravy.webp?a=1&b=1&s=612x612&w=0&k=20&c=cxrCV-R3rTl_KE9l1IMcHHEEYBkQ-V7GoRENIgigDAo=","desc"=>"6 ghante slow cooked nihari, bilkul ammi ke hath jaisa taste.","ingredients"=>"Beef, Atta, Adrak, Lemon, Hari Mirch, Nihari Masala","time"=>"35 min","rating"=>"4.9","category"=>"Breakfast"],
  5 => ["name"=>"BBQ Platter","price"=>1850,"img"=>"https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=800","desc"=>"Family platter - Malai boti, tikka, seekh kebab, sab kuch ek hi plate me.","ingredients"=>"Chicken Tikka, Malai Boti, Seekh Kebab, Naan, Chutney","time"=>"40 min","rating"=>"5.0","category"=>"Dinner"],
  6 => ["name"=>"Zinger Burger","price"=>650,"img"=>"https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=800","desc"=>"Crispy zinger, cheese, mayo aur fresh salad ke sath.","ingredients"=>"Chicken Fillet, Cheese, Mayo, Salad, Bun","time"=>"15 min","rating"=>"4.7","category"=>"Lunch"],
  7 => ["name"=>"Halwa Puri","price"=>350,"img"=>"https://media.istockphoto.com/id/1049742868/photo/suji-sooji-halwa-puri-or-shira-poori-with-black-chana-masala-breakfast-served-in-a-plate-and.webp?a=1&b=1&s=612x612&w=0&k=20&c=1K_d85_T6PLHufZ5jpzH7wIii3EKoKS8MGjnT_1d6nA=","desc"=>"Desi nashta, crispy puri, halwa aur chana ke sath.","ingredients"=>"Maida, Suji, Chana, Desi Ghee, Sugar","time"=>"15 min","rating"=>"4.8","category"=>"Breakfast"],
  8 => ["name"=>"Anda Paratha","price"=>280,"img"=>"https://media.istockphoto.com/id/1436499626/photo/anda-paratha-or-omelet-paratha-served-in-a-plate-isolated-on-background-top-view-of-indian.webp?a=1&b=1&s=612x612&w=0&k=20&c=M-iZbhR7EIHgTumdK-lb4_2FFOYNigUXwkm0WIHmBhs=","desc"=>"Desi ghee paratha, anda aur karak chai ke sath.","ingredients"=>"Atta, Anda, Desi Ghee, Chai","time"=>"10 min","rating"=>"4.7","category"=>"Breakfast"],
  9 => ["name"=>"Chana Chaat","price"=>300,"img"=>"https://wpassets.graana.com/blog/wp-content/uploads/2023/02/Chana-Chaat-served-in-a-plate.jpg","desc"=>"Spicy, tangy chana chaat, imli chutney ke sath.","ingredients"=>"Chana, Pyaz, Tamatar, Imli, Chaat Masala","time"=>"10 min","rating"=>"4.6","category"=>"Breakfast"],
  10 => ["name"=>"French Toast","price"=>400,"img"=>"https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=800","desc"=>"Honey aur fresh fruits ke sath soft french toast.","ingredients"=>"Bread, Anda, Doodh, Honey, Fruits","time"=>"12 min","rating"=>"4.7","category"=>"Breakfast"],
  11 => ["name"=>"Omelette Platter","price"=>380,"img"=>"https://images.unsplash.com/photo-1525351484163-7529414344d8?w=800","desc"=>"Cheese omelette, toast aur chai ka complete nashta.","ingredients"=>"Anda, Cheese, Bread, Chai","time"=>"10 min","rating"=>"4.6","category"=>"Breakfast"],
  12 => ["name"=>"Chicken Handi","price"=>850,"img"=>"https://www.thecookaway.com/cdn/shop/files/chicken_handi-min.jpg?v=1783612081&width=1280","desc"=>"Creamy chicken handi, rich taste, naan ke sath.","ingredients"=>"Chicken, Cream, Tamatar, Garam Masala","time"=>"30 min","rating"=>"4.8","category"=>"Lunch"],
  13 => ["name"=>"Chicken Tikka","price"=>550,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQjb3oEKADq16bRqtxf8-dEi1lteT5Lyug8Ip3nq3xRgQ&s=10","desc"=>"Smoky, juicy chicken tikka, BBQ style.","ingredients"=>"Chicken, Dahi, BBQ Masala, Lemon","time"=>"20 min","rating"=>"4.8","category"=>"Lunch"],
  14 => ["name"=>"Daal Makhani","price"=>500,"img"=>"https://www.desitadkafood.ca/dal%20makhani.webp","desc"=>"Creamy daal, makhan aur rice ke sath.","ingredients"=>"Daal, Makhan, Cream, Rice","time"=>"25 min","rating"=>"4.7","category"=>"Lunch"],
  15 => ["name"=>"Beef Biryani","price"=>550,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS1gNWuB81ZO94C82ExsPHrH8fkz6OEHlBd9nNP7cQlOA&s=10","desc"=>"Spicy beef biryani, basmati rice ke sath.","ingredients"=>"Beef, Basmati Rice, Dahi, Biryani Masala","time"=>"30 min","rating"=>"4.8","category"=>"Lunch"],
  16 => ["name"=>"Chicken Shawarma","price"=>420,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSub3QlaW21vYL3K1ZVdirb7fJG7UQj8PSUaT7Dt-O96w&s=10","desc"=>"Garlic sauce, fries aur soft pita me shawarma.","ingredients"=>"Chicken, Pita, Garlic Sauce, Fries","time"=>"15 min","rating"=>"4.7","category"=>"Lunch"],
  17 => ["name"=>"Malai Boti","price"=>750,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSogKc1iuscBddLoFTPwFBnH9-JyjQHP83YTNpPM4S5rw&s=10","desc"=>"Creamy, soft malai boti, BBQ style.","ingredients"=>"Chicken, Cream, Cheese, BBQ Masala","time"=>"20 min","rating"=>"4.9","category"=>"Dinner"],
  18 => ["name"=>"Beef Steak","price"=>1250,"img"=>"https://images.unsplash.com/photo-1544025162-d76694265947?w=800","desc"=>"Grilled beef steak, pepper sauce ke sath.","ingredients"=>"Beef, Pepper Sauce, Fries, Salad","time"=>"25 min","rating"=>"4.8","category"=>"Dinner"],
  19 => ["name"=>"Mutton Karahi","price"=>1450,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTiPVeTl9COellVadf71yQst8pGHMp0dxZIPBIucmdBGQ&s=10","desc"=>"Desi mutton karahi, slow cooked, fresh masala.","ingredients"=>"Mutton, Tamatar, Adrak, Desi Ghee","time"=>"35 min","rating"=>"4.9","category"=>"Dinner"],
  20 => ["name"=>"Chicken Alfredo Pasta","price"=>850,"img"=>"https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=800","desc"=>"Creamy white sauce pasta, chicken ke sath.","ingredients"=>"Pasta, Chicken, Cream, Cheese","time"=>"20 min","rating"=>"4.7","category"=>"Dinner"],
  21 => ["name"=>"Gulab Jamun","price"=>250,"img"=>"https://images.unsplash.com/photo-1666190092159-3171cf0fbb12?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Hot, soft gulab jamun - 2 pc, sheera ke sath.","ingredients"=>"Khoya, Maida, Sugar, Sheera","time"=>"10 min","rating"=>"4.9","category"=>"Dessert"],
  22 => ["name"=>"Kheer","price"=>300,"img"=>"https://plus.unsplash.com/premium_photo-1672076781341-4be6b995984c?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Creamy kheer, pista topping ke sath.","ingredients"=>"Doodh, Rice, Sugar, Pista","time"=>"10 min","rating"=>"4.8","category"=>"Dessert"],
  23 => ["name"=>"Ice Cream Sundae","price"=>450,"img"=>"https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=800","desc"=>"Chocolate + vanilla ice cream, sundae style.","ingredients"=>"Ice Cream, Chocolate, Nuts","time"=>"5 min","rating"=>"4.8","category"=>"Dessert"],
  24 => ["name"=>"Chocolate Cake","price"=>550,"img"=>"https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800","desc"=>"Soft, rich chocolate cake, creamy frosting.","ingredients"=>"Maida, Chocolate, Cream, Sugar","time"=>"10 min","rating"=>"4.9","category"=>"Dessert"],
  25 => ["name"=>"Mango Lassi","price"=>280,"img"=>"https://images.unsplash.com/photo-1544145945-f90425340c7e?w=800","desc"=>"Fresh mango aur dahi ki thick lassi.","ingredients"=>"Mango, Dahi, Sugar, Ice","time"=>"5 min","rating"=>"4.9","category"=>"Drink"],
  26 => ["name"=>"Mint Margarita","price"=>320,"img"=>"https://plus.unsplash.com/premium_photo-1675779427354-ccac79c71f8e?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Chilled mint margarita, refreshing.","ingredients"=>"Mint, Lemon, Soda, Sugar","time"=>"5 min","rating"=>"4.8","category"=>"Drink"],
  27 => ["name"=>"Cold Coffee","price"=>350,"img"=>"https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Iced cold coffee, creamy aur chilled.","ingredients"=>"Coffee, Doodh, Ice, Sugar","time"=>"5 min","rating"=>"4.7","category"=>"Drink"],
  28 => ["name"=>"Karak Chai","price"=>150,"img"=>"https://images.unsplash.com/photo-1541167760496-1628856ab772?w=800","desc"=>"Desi doodh patti, karak chai.","ingredients"=>"Doodh, Patti, Sugar, Elaichi","time"=>"5 min","rating"=>"4.9","category"=>"Drink"],
  29 => ["name"=>"Pancakes","price"=>450,"img"=>"https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=800","desc"=>"Soft pancakes, maple syrup aur butter ke sath.","ingredients"=>"Maida, Anda, Doodh, Maple Syrup","time"=>"12 min","rating"=>"4.7","category"=>"Breakfast"],
  30 => ["name"=>"Vegetable Salad Bowl","price"=>350,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRu3BWlJcuuXv2ovDydEbogRdSKN4HxyNyuZNDSDxvCXA&s=10","desc"=>"Fresh vegetables, healthy aur light salad.","ingredients"=>"Salad, Cucumber, Tamatar, Lemon","time"=>"8 min","rating"=>"4.6","category"=>"Breakfast"],
  31 => ["name"=>"Aloo Paratha","price"=>300,"img"=>"https://media.istockphoto.com/id/1432760289/photo/aloo-paratha-or-potato-stuffed-flat-bread-on-a-wooden-background-served-with-curd-and-sauce.webp?a=1&b=1&s=612x612&w=0&k=20&c=hf5y4uIoh-WgagzfAhBHvyByF6e_jgB4_OB5zZZKVk0=","desc"=>"Aloo bhara paratha, dahi aur makhan ke sath.","ingredients"=>"Atta, Aloo, Dahi, Makhan","time"=>"12 min","rating"=>"4.8","category"=>"Breakfast"],
  32 => ["name"=>"Paye","price"=>700,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSC9-8kdHZGe2yy7fHsmPBt4LoZEAny1oto35t_JMdu2g&s=10","desc"=>"Desi paye, slow cooked, naan ke sath.","ingredients"=>"Paye, Masala, Naan, Lemon","time"=>"35 min","rating"=>"4.8","category"=>"Breakfast"],
  33 => ["name"=>"Club Sandwich","price"=>420,"img"=>"https://plus.unsplash.com/premium_photo-1738802845911-809a01acfa50?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Chicken, egg aur mayo wala club sandwich.","ingredients"=>"Bread, Chicken, Anda, Mayo","time"=>"10 min","rating"=>"4.7","category"=>"Breakfast"],
  34 => ["name"=>"Dahi Bhallay","price"=>280,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS4RNTGqPP_bFjYS9pc_PZ57T66_ag7xwDXXM6thGTWxA&s=10","desc"=>"Meetha dahi, chatpata bhallay.","ingredients"=>"Daal, Dahi, Imli, Chaat Masala","time"=>"10 min","rating"=>"4.7","category"=>"Breakfast"],
  35 => ["name"=>"Chicken Pizza","price"=>950,"img"=>"https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=800","desc"=>"Cheesy pizza, tikka topping ke sath.","ingredients"=>"Dough, Cheese, Chicken Tikka, Sauce","time"=>"20 min","rating"=>"4.8","category"=>"Lunch"],
  36 => ["name"=>"Beef Burger","price"=>700,"img"=>"https://images.unsplash.com/photo-1550547660-d9450f859349?w=800","desc"=>"Juicy beef burger, cheese aur fries ke sath.","ingredients"=>"Beef Patty, Bun, Cheese, Fries","time"=>"15 min","rating"=>"4.8","category"=>"Lunch"],
  37 => ["name"=>"Chicken Chowmein","price"=>600,"img"=>"https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=800","desc"=>"Chinese chowmein, spicy chicken ke sath.","ingredients"=>"Noodles, Chicken, Vegetables, Sauce","time"=>"15 min","rating"=>"4.7","category"=>"Lunch"],
  38 => ["name"=>"Fried Rice","price"=>550,"img"=>"https://images.unsplash.com/photo-1585032226651-759b368d7246?w=800","desc"=>"Egg + chicken fried rice, Chinese style.","ingredients"=>"Rice, Anda, Chicken, Soya Sauce","time"=>"15 min","rating"=>"4.7","category"=>"Lunch"],
  39 => ["name"=>"Chicken Pulao","price"=>480,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1DK2HkqT9O7vz2DujnUA7M_7b9pV7KC0frmiSrVA_Tw&s=10","desc"=>"Light, aromatic chicken pulao.","ingredients"=>"Rice, Chicken, Yakhni, Garam Masala","time"=>"25 min","rating"=>"4.8","category"=>"Lunch"],
  40 => ["name"=>"Qeema Naan","price"=>520,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQFMNWRq7NYaaJyeHfj7GLgvVR-pKE5WEwaTNXmJLjr4Q&s=10","desc"=>"Keema bhara naan, crispy aur spicy.","ingredients"=>"Atta, Keema, Pyaz, Hari Mirch","time"=>"18 min","rating"=>"4.8","category"=>"Lunch"],
  41 => ["name"=>"Grilled Chicken","price"=>900,"img"=>"https://images.unsplash.com/photo-1600891964092-4316c288032e?w=800","desc"=>"Healthy grilled chicken, lemon aur herbs ke sath.","ingredients"=>"Chicken, Lemon, Herbs, Olive Oil","time"=>"20 min","rating"=>"4.8","category"=>"Dinner"],
  42 => ["name"=>"Chicken Jalfrezi","price"=>880,"img"=>"https://mcgraphics.blob.core.windows.net/blogimages/1346/image1.jpg","desc"=>"Spicy chicken jalfrezi, capsicum ke sath.","ingredients"=>"Chicken, Capsicum, Pyaz, Tamatar","time"=>"25 min","rating"=>"4.7","category"=>"Dinner"],
  43 => ["name"=>"Beef Steak Platter","price"=>1550,"img"=>"https://images.unsplash.com/photo-1558030006-450675393462?w=800","desc"=>"Beef steak platter, fries aur sauce ke sath.","ingredients"=>"Beef Steak, Fries, Sauce, Salad","time"=>"25 min","rating"=>"4.9","category"=>"Dinner"],
  44 => ["name"=>"Chicken Sajji","price"=>1450,"img"=>"https://images.unsplash.com/photo-1595295333158-4742f28fbd85?w=800","desc"=>"Balochi chicken sajji, full chicken.","ingredients"=>"Full Chicken, Sajji Masala, Naan","time"=>"40 min","rating"=>"4.9","category"=>"Dinner"],
  45 => ["name"=>"Mutton Biryani","price"=>750,"img"=>"https://images.unsplash.com/photo-1631515243349-e0cb75fb8d3a?w=800","desc"=>"Rich, spicy mutton biryani, basmati rice.","ingredients"=>"Mutton, Basmati Rice, Dahi, Masala","time"=>"30 min","rating"=>"4.9","category"=>"Dinner"],
  46 => ["name"=>"Chicken Roast","price"=>1250,"img"=>"https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=800","desc"=>"Full chicken roast, gravy ke sath.","ingredients"=>"Full Chicken, Gravy, Salad","time"=>"35 min","rating"=>"4.8","category"=>"Dinner"],
  47 => ["name"=>"Fish Karahi","price"=>1100,"img"=>"https://media.istockphoto.com/id/2043767125/photo/lemon-being-squeezed-over-shrimp-tandoori.webp?a=1&b=1&s=612x612&w=0&k=20&c=PY22LRPcA6rgfLXIA_2m7PoI_aYtHOB-FyM5DIXEtJQ=","desc"=>"Fresh fish, masala karahi, naan ke sath.","ingredients"=>"Fish, Tamatar, Adrak, Hari Mirch, Masala","time"=>"20 min","rating"=>"4.8","category"=>"Dinner"],
  48 => ["name"=>"Butter Chicken","price"=>950,"img"=>"https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=800","desc"=>"Creamy, tomato butter chicken, naan ke sath.","ingredients"=>"Chicken, Tomato, Cream, Makhan, Garam Masala","time"=>"25 min","rating"=>"4.9","category"=>"Dinner"],
  49 => ["name"=>"Ras Malai","price"=>350,"img"=>"https://media.istockphoto.com/id/515853026/photo/traditional-rasmalai-or-ras-malai-indian-dessert-bengali-sweet.webp?a=1&b=1&s=612x612&w=0&k=20&c=M_bkgtt4nYVBSvX5RrWxjG-y07gOvCyFH4x9aiQOVZo=","desc"=>"Soft, creamy ras malai, pista topping ke sath.","ingredients"=>"Doodh, Paneer, Sugar, Pista","time"=>"10 min","rating"=>"4.9","category"=>"Dessert"],
  50 => ["name"=>"Brownie","price"=>400,"img"=>"https://images.unsplash.com/photo-1481391319762-47dff72954d9?w=800","desc"=>"Chocolate brownie, hot, ice cream ke sath.","ingredients"=>"Chocolate, Maida, Sugar, Ice Cream","time"=>"10 min","rating"=>"4.8","category"=>"Dessert"],
  51 => ["name"=>"Strawberry Cake","price"=>550,"img"=>"https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=800","desc"=>"Fresh strawberry cake, creamy aur soft.","ingredients"=>"Maida, Strawberry, Cream, Sugar","time"=>"10 min","rating"=>"4.8","category"=>"Dessert"],
  52 => ["name"=>"Jalebi","price"=>280,"img"=>"https://images.unsplash.com/photo-1622715395476-3dbcd161df05?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Crispy, syrup wali hot jalebi.","ingredients"=>"Maida, Sugar, Sheera, Desi Ghee","time"=>"8 min","rating"=>"4.8","category"=>"Dessert"],
  53 => ["name"=>"Kulfi Falooda","price"=>380,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTHEJq7_mwJA4ig_XaT5WgPYqNSmU-CX-6gIqc-6teZNA&s=10","desc"=>"Kulfi, falooda, dry fruits ke sath.","ingredients"=>"Kulfi, Falooda, Doodh, Dry Fruits","time"=>"8 min","rating"=>"4.8","category"=>"Dessert"],
  54 => ["name"=>"Custard","price"=>320,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQl84hK08yxiBI_o2Kw1zZIPS-34Y4-JcUzHuMbL8akCw&s=10","desc"=>"Fruit custard, creamy aur chilled.","ingredients"=>"Doodh, Custard, Fruits, Sugar","time"=>"8 min","rating"=>"4.6","category"=>"Dessert"],
  55 => ["name"=>"Fresh Orange Juice","price"=>300,"img"=>"https://media.istockphoto.com/id/452030153/photo/portion-of-fresh-made-orange-juice.webp?a=1&b=1&s=612x612&w=0&k=20&c=3SyXQPnUPF9IJ5wnKtCo7xvu0OOVWBkyhVx-UCFeaLY=","desc"=>"100% fresh orange juice, no sugar.","ingredients"=>"Orange, Ice","time"=>"5 min","rating"=>"4.8","category"=>"Drink"],
  56 => ["name"=>"Banana Shake","price"=>350,"img"=>"https://plus.unsplash.com/premium_photo-1669687173644-21c1381f9183?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Thick, creamy banana shake, dates ke sath.","ingredients"=>"Banana, Doodh, Dates, Ice","time"=>"5 min","rating"=>"4.7","category"=>"Drink"],
  57 => ["name"=>"Coca Cola - Can","price"=>180,"img"=>"https://images.unsplash.com/photo-1437418747212-8d9709afab22?w=800","desc"=>"Chilled Coca Cola, 330ml can.","ingredients"=>"Coca Cola, Ice","time"=>"2 min","rating"=>"4.7","category"=>"Drink"],
  58 => ["name"=>"Strawberry Shake","price"=>380,"img"=>"https://plus.unsplash.com/premium_photo-1669686982303-7da68cdd4595?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Fresh strawberry shake, milk ke sath.","ingredients"=>"Strawberry, Doodh, Ice Cream","time"=>"5 min","rating"=>"4.8","category"=>"Drink"],
  59 => ["name"=>"Oreo Shake","price"=>450,"img"=>"https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Oreo + ice cream shake, thick aur chocolatey.","ingredients"=>"Oreo, Doodh, Ice Cream","time"=>"5 min","rating"=>"4.8","category"=>"Drink"],
  60 => ["name"=>"Green Tea","price"=>200,"img"=>"https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=800","desc"=>"Healthy green tea, lemon aur honey ke sath.","ingredients"=>"Green Tea, Lemon, Honey, Pani","time"=>"5 min","rating"=>"4.7","category"=>"Drink"],
  61 => ["name"=>"Suji Halwa","price"=>300,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPg2Kp4vos7cEUYKdJlF9BX7GGwSYlc85cox2ow8oGCw&s=10","desc"=>"Garam suji halwa, desi ghee wala.","ingredients"=>"Suji, Desi Ghee, Sugar, Dry Fruits","time"=>"10 min","rating"=>"4.8","category"=>"Breakfast"],
  62 => ["name"=>"Keema Paratha","price"=>420,"img"=>"https://dailylife.pk/wp-content/uploads/2026/10/dlimg5-keema-paratha-1024x683.png","desc"=>"Spicy keema bhara paratha, dahi ke sath.","ingredients"=>"Atta, Keema, Pyaz, Hari Mirch","time"=>"12 min","rating"=>"4.8","category"=>"Breakfast"],
  63 => ["name"=>"Chicken Paratha Roll","price"=>450,"img"=>"https://www.sugarspicenmore.com/wp-content/uploads/2023/05/Chicken-Paratha-Roll-5.jpg","desc"=>"Crispy paratha roll, chicken aur chutney ke sath.","ingredients"=>"Paratha, Chicken, Chutney, Pyaz","time"=>"12 min","rating"=>"4.8","category"=>"Breakfast"],
 64 => ["name"=>"Masala Chai + Rusk","price"=>200,"img"=>"https://myemeraldhealth.com/wp-content/uploads/2024/09/masala-chai-600x400.jpg","desc"=>"Karak masala chai, crispy rusk ke sath.","ingredients"=>"Doodh, Patti, Masala, Rusk","time"=>"5 min","rating"=>"4.9","category"=>"Breakfast"],
 65 => ["name"=>"Fruit Chaat","price"=>320,"img"=>"https://plus.unsplash.com/premium_photo-1664478279991-832059d65835?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D","desc"=>"Fresh fruits, chaat masala ke sath.","ingredients"=>"Fruits, Chaat Masala, Lemon","time"=>"8 min","rating"=>"4.7","category"=>"Breakfast"],
  66 => ["name"=>"Cheese Paratha","price"=>380,"img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTy9mgO8KtTIvOi_oxUO0RRUA75hlYhZd_txcVhfMboSg&s=10","desc"=>"Cheesy, crispy paratha, dahi ke sath.","ingredients"=>"Atta, Cheese, Dahi, Makhan","time"=>"12 min","rating"=>"4.8","category"=>"Breakfast"],
];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$d = $dishes[$id] ?? $dishes[1];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $d['name']; ?> - Zaika</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR - Same as index.php ===== -->

<nav class="navbar">
  <a href="index.php" class="logo-box">
    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" alt="Zaika Logo" class="logo-img">
    <span>Zaika <b>- Taste of Lahore</b></span>
  </a>
  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li><a href="menu.php">Menu</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="order.php">Order Now</a></li>
    <li><a href="booking.php">Booking</a></li>
    <li><a href="services.php">Services</a></li>
    <li><a href="reviews.php">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="register.php" class="login-btn">Register</a></li>
    <li><a href="admin.php" class="login-btn">Admin</a></li>
  </ul>
</nav>

<div class="wrap"><div class="card">
<img src="<?php echo $d['img']; ?>">
<div class="body">
<h1><?php echo $d['name']; ?></h1>
<div class="price">Rs <?php echo $d['price']; ?> • ⭐ <?php echo $d['rating']; ?> • <?php echo $d['category']; ?></div>
<div class="meta">⏱ <?php echo $d['time']; ?> • 🚚 Free Delivery</div>
<p class="desc"><?php echo $d['desc']; ?></p>
<h3>Ingredients:</h3>
<p class="desc"><?php echo $d['ingredients']; ?></p>
<div class="qty"><button onclick="changeQty(-1)">-</button><span id="qtyNum">1</span><button onclick="changeQty(1)">+</button><span>Qty</span></div>
<button class="btn" onclick="addToCart()">Add to Cart - Rs <?php echo $d['price']; ?></button>
<a href="menu.php">← Back to Menu</a>
</div></div></div>

<!-- ===== FOOTER - Same as index.php ===== -->
<footer class="footer">
  <div class="footer-grid">
    <div>
      <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=100" class="footer-logo" alt="Zaika Logo">
      <p>Zaika - Lahore ka sab se pasandeeda restaurant. Fresh, Halal aur mazedar khana - rozana.</p>
      <p>📍 Main Gulberg, Lahore<br>📞 0300-1234567<br>✉️ info@zaika.com</p>
    </div>
    <div>
      <h4>Quick Links</h4>
      <a href="menu.php">Menu</a><br>
      <a href="order.php">Order Now</a><br>
      <a href="booking.php">Table Booking</a><br>
      <a href="reviews.php">Reviews</a>
    </div>
    <div>
      <h4>Opening Hours</h4>
      <p>Breakfast: 7 AM - 11 AM<br>Lunch: 12 PM - 4 PM<br>Dinner: 6 PM - 11 PM<br>Open 7 Days</p>
    </div>
    <div>
      <h4>Follow Us</h4>
      <p>Instagram | Facebook | TikTok</p>
      <p>Subscribe for offers:</p>
      <input placeholder="Your Email"><button>Subscribe</button>
    </div>
  </div>
  <div class="footer-bottom">© 2026 Zaika - Taste of Lahore | Made by Laraib Fatima | All Rights Reserved</div>
</footer>

<script>
let qty = 1;
function changeQty(n){
  qty = qty + n;
  if(qty < 1) qty = 1;
  document.getElementById('qtyNum').innerText = qty;
}
function addToCart(){
  let cart = JSON.parse(localStorage.getItem('zaika_cart') || '[]');
  cart.push({
    id: <?php echo $id; ?>,
    name: "<?php echo $d['name']; ?>",
    price: <?php echo $d['price']; ?>,
    img: "<?php echo $d['img']; ?>",
    qty: qty
  });
  localStorage.setItem('zaika_cart', JSON.stringify(cart));
  window.location.href = 'cart.php';
}
</script>

</body>
</html>