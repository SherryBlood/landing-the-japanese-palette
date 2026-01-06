<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="icons/pageicon.png" type="image/png">
  <title>The Japan Palette</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="light-mode">
  <svg aria-hidden="true" style="position: absolute; width: 0; height: 0; overflow: hidden;">
    <?php include 'icons/icon.html'; ?>
  </svg>

  <div class="grid-container">
    <section class="grid-item header-section">
      <div class="header-container">
        <a href="index.php">
          <svg class="icon icon-chopsticks">
            <use xlink:href="#icon-chopsticks"></use>
          </svg>
        </a>
        <label class="switch-day-night-mode">
          <input type="checkbox" id="dayNightToggle">
          <span class="slider"></span>
        </label>
        <button class="btn take-order-btn modal-open-btn">Take order</button>
      </div>
    </section>
    <section class="grid-item hero-section">
      <div class="hero-container">
        <h1>The Japan Palette</h1>
      </div>
    </section>
    <section class="grid-item nav-section">
      <nav>
        <ul class="nav-links" id="navLinks">
          <li class="li-nav-links"><a class="a-li-nav-links" href="#mainInfo">Main info</a></li>
          <li class="li-nav-links"><a class="a-li-nav-links" href="#cookers">Cookers</a></li>
          <li class="li-nav-links"><a class="a-li-nav-links" href="#dishes">Dishes</a></li>
          <li class="li-nav-links"><a class="a-li-nav-links" href="#contact">Contact info</a></li>
        </ul>
      </nav>
    </section>
    <section class="grid-item main-info-section" id="mainInfo">
      <div class="main-info-container">
        <div class="main-info-text">
          <h2>Welcome to The Japan Palette!</h2>
          <p class="main-p">We bring the authentic taste of Japan to your table.</p>
          <p class="main-p">Our chefs are dedicated to crafting exquisite dishes using traditional techniques and the finest ingredients.</p>
        </div>
        <div class="main-info-img">
          <img class="main-img" src="images/main.jpg" alt="The Japan taste">
        </div>
      </div>
    </section>
    <section class="grid-item cookers-section" id="cookers">
      <h3>Our Cookers</h3>
      <div class="cookers-container">
        <div class="that-cooker">
          <div class="cookers-info">
            <img class="cooker-img" src="images/cookers/cooker1.jpg" alt="The cooker #1">
          </div>
          <div class="cookers-info">
            <h4>Ren Takamori</h4>
            <p class="title-of-cooker">The Artisan of Kaiseki Harmony</p>
            <p class="cooker-p">Ren crafts traditional kaiseki meals with the precision of a calligrapher and the soul of a poet. Each dish he composes is a seasonal reflection of nature — fleeting, delicate, and unforgettable. His cuisine whispers the philosophy of wabi-sabi: the beauty of impermanence.</p>
          </div>
        </div>
        <div class="that-cooker">
          <div class="cookers-info">
            <img class="cooker-img" src="images/cookers/cooker2.jpg" alt="The cooker #2">
          </div>
          <div class="cookers-info">
            <h4>Aiko Nishimura</h4>
            <p class="title-of-cooker">The Whisperer of Umami</p>
            <p class="cooker-p">Aiko specializes in fermentation and dashi, gently unlocking the fifth taste — umami — through age-old methods and intuitive balance. Her broths and pickled delicacies feel like home, like memory, like something ancient and sacred reborn.</p>
          </div>
        </div>
        <div class="that-cooker">
          <div class="cookers-info">
            <img class="cooker-img" src="images/cookers/cooker3.jpg" alt="The cooker #3">
          </div>
          <div class="cookers-info">
            <h4>Toru Hayashi</h4>
            <p class="title-of-cooker">The Flame Behind the Izakaya</p>
            <p class="cooker-p">Toru brings soulful energy to the bustling rhythm of an izakaya kitchen, where grilled skewers (yakitori) sizzle over charcoal and flavors are bold but never brash. His cooking is about joy, laughter, and the quiet artistry hidden in everyday plates.</p>
          </div>
        </div>
        <div class="that-cooker">
          <div class="cookers-info">
            <img class="cooker-img" src="images/cookers/cooker4.jpg" alt="The cooker #4">
          </div>
          <div class="cookers-info">
            <h4>Mei Sakamoto</h4>
            <p class="title-of-cooker">The Poet of Plant-Based Washoku</p>
            <p class="cooker-p">Mei reimagines traditional washoku through a modern, plant-based lens — drawing from Zen Buddhist shōjin ryōri to create dishes that are as nourishing to the spirit as to the body. Her plates are gardens: calm, mindful, and impossibly elegant.</p>
          </div>
        </div>
        <div class="that-cooker">
          <div class="cookers-info">
            <img class="cooker-img" src="images/cookers/cooker5.jpg" alt="The cooker #5">
          </div>
          <div class="cookers-info">
            <h4>Kaito Moriyama</h4>
            <p class="title-of-cooker">The Sculptor of Sushi Silence</p>
            <p class="cooker-p">In his minimalist sushi atelier, Kaito works in stillness — letting nigiri and sashimi speak without words. Every movement is intentional, every cut a meditation. His work is less about the fish, more about the moment it creates on the tongue.</p>
          </div>
        </div>
        <div class="that-cooker">
          <div class="cookers-info">
            <img class="cooker-img" src="images/cookers/cooker6.jpg" alt="The cooker #6">
          </div>
          <div class="cookers-info">
            <h4>Yuna Kisaragi</h4>
            <p class="title-of-cooker">The Dreamweaver of Wagashi</p>
            <p class="cooker-p">Yuna sculpts wagashi — traditional Japanese confections — as if crafting dreams from color, texture, and silence. Her sweets are inspired by haiku poetry and the passing seasons: cherry blossoms in spring, moonlight in autumn, snow melting in the palm. Each creation is not just a dessert, but a moment of stillness, beauty, and quiet contemplation.</p>
          </div>
        </div>
      </div>
    </section>
    <section class="grid-item dishes-section" id="dishes">
      <h3>Our Dishes</h3>
      <div class="dishes-container">
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish1.jpeg" alt="The dish #1">
          </div>
          <div class="dishes-info-text">
            <h4>Sakura Bento</h4>
            <p>A seasonal bento box featuring delicately arranged vegetables, grilled fish, pickles, and rice with cherry blossom petals.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish2.jpeg" alt="The dish #2">
          </div>
          <div class="dishes-info-text">
            <h4>Dashi Egg Custard</h4>
            <p>A silky steamed egg custard infused with kombu and bonito dashi, hiding small treasures like shrimp and shiitake mushrooms.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish3.jpeg" alt="The dish #3">
          </div>
          <div class="dishes-info-text">
            <h4>Yakitori Negima</h4>
            <p>Skewers of juicy grilled chicken thigh alternated with scallions, basted with a rich tare sauce over hot charcoal.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish4.jpeg" alt="The dish #4">
          </div>
          <div class="dishes-info-text">
            <h4>Kinoko Donburi</h4>
            <p>A warm bowl of steamed rice topped with sautéed seasonal mushrooms, soy glaze, and toasted sesame.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish5.jpeg" alt="The dish #5">
          </div>
          <div class="dishes-info-text">
            <h4>Edamame Tofu with Yuzu Kosho</h4>
            <p>A vibrant green tofu made from edamame beans, served chilled with citrusy yuzu pepper paste.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish6.jpeg" alt="The dish #6">
          </div>
          <div class="dishes-info-text">
            <h4>Nigiri: Sea Bream with Sudachi Zest</h4>
            <p>Hand-pressed sushi with delicate slices of madai (sea bream), topped with grated zest of sudachi citrus.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish7.jpg" alt="The dish #7">
          </div>
          <div class="dishes-info-text">
            <h4>Kohada Nigiri</h4>
            <p>Lightly cured gizzard shad, skillfully sliced and layered atop vinegared rice. A traditional Edomae sushi.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish8.jpg" alt="The dish #8">
          </div>
          <div class="dishes-info-text">
            <h4>Hanami Dango</h4>
            <p>Three-colored rice dumplings on a skewer — pink, white, and green — enjoyed during cherry blossom viewing.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish9.jpeg" alt="The dish #9">
          </div>
          <div class="dishes-info-text">
            <h4>Nerikiri Wagashi: Camellia Bloom</h4>
            <p>Hand-shaped bean paste confection resembling a blooming camellia, filled with sweet red bean.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish10.jpeg" alt="The dish #10">
          </div>
          <div class="dishes-info-text">
            <h4>Nasu Dengaku</h4>
            <p>Grilled eggplant glazed with sweet miso sauce and broiled until caramelized.</p>
          </div>
        </div>
        <div class="dishes-element">
          <div class="dishes-info-img">
            <img class="dish-img" src="images/dishes/dish11.jpeg" alt="The dish #11">
          </div>
          <div class="dishes-info-text">
            <h4>Umeboshi Onigiri</h4>
            <p>Rice ball with a salty-sour pickled plum center, wrapped in a strip of nori seaweed.</p>
          </div>
        </div>
      </div>
    </section>
    <section class="grid-item contact-section" id="contact">
      <h3>Contact Info</h3>
      <div class="contact-container">
        <div class="contact-info-links">
          <p>For inquiries or reservations, please contact us at:</p>
          <div class="contact-social-links">
            <div class="contact-phone-email">
              <p>Our phone numbers:</p>
              <div><a class="phone-number-link" href="tel:+111111111111">+111111111111</a></div>
              <div><a class="phone-number-link" href="tel:+222222222222">+222222222222</a></div>
            </div>
            <div class="contact-phone-email">
              <p>Our email:</p>
              <div><a class="email-link" href="mailto:thejapanpalette@gmail.com">thejapanpalette@gmail.com</a></div>
            </div>
          </div>
          <div class="contanct-icons-links">
            <a href="#">
              <svg class="icon icon-instagram">
                <use xlink:href="#icon-instagram"></use>
              </svg>
            </a>
            <a href="#">
              <svg class="icon icon-facebook">
                <use xlink:href="#icon-facebook"></use>
              </svg>
            </a>
          </div>
        </div>
        <div class="contact-info-form">
          <form class="form-contact" action="" autocomplete="off">
            <div class="form-field">
              <input class="form-inp" type="text" id="clientName" name="client-name" placeholder="" required>
              <label class="label-form-inp" for="clientName">Your name</label>
            </div>
            <div class="form-field">
              <input class="form-inp" type="tel" id="clientPhone" name="client-phone" pattern="^\+[0-9]{12}" placeholder="" required>
              <label class="label-form-inp" for="clientPhone">Your phone number</label>
            </div>
            <div class="form-field">
              <input class="form-inp" type="email" id="clientEmail" name="client-email" placeholder="" required>
              <label class="label-form-inp" for="clientEmail">Your email</label>
            </div>
            <button class="btn" type="submit">Send</button>
          </form>
        </div>
      </div>
    </section>
    <?php include('includes/footer.php'); ?>