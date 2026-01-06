<section class="grid-item footer-section">
    <div class="footer-container">
        <a href="index.php">
            <svg class="icon icon-chopsticks">
                <use xlink:href="#icon-chopsticks"></use>
            </svg>
        </a>
        <div class="footer-info">
            <p class="footer-general">Work Time</p>
            <p>Monday to Friday</p>
            <p>10:00 - 22:00</p>
        </div>
        <div class="footer-info">
            <p class="footer-general">Contact Info</p>
            <p><a class="footer-link" href="tel:+111111111111">+111111111111</a></p>
            <p><a class="footer-link" href="tel:+222222222222">+222222222222</a></p>
            <p><a class="footer-link" href="mailto:thejapanpalette@gmail.com">thejapanpalette@gmail.com</a></p>
            <div class="footer-icons-links">
                <a href="#">
                    <svg class="icon icon-instagram icon-footer">
                        <use xlink:href="#icon-instagram"></use>
                    </svg>
                </a>
                <a href="#">
                    <svg class="icon icon-facebook icon-footer">
                        <use xlink:href="#icon-facebook"></use>
                    </svg>
                </a>
            </div>
        </div>
        <div class="footer-info">
            <p><a class="footer-link footer-privacy" href="#">Our privacy</a></p>
            <p class="footer-privacy">&copy The Japanese Palette</p>
        </div>
    </div>
</section>
</div>
<div class="backdrop is-hidden">
    <div class="modal">
        <button class="btn modal-close-btn" type="button">Close</button>
        <form class="modal-form" action="" autocomplete="off">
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
<script src="js/switch-mode.js"></script>
<script src="js/modal-order.js"></script>
</body>

</html>