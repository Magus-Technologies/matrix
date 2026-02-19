<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

        <div class="logo-box">
            <a href="index.html" aria-label="logo image"><img src="assets/images/logo-1.png" width="155"
                                                              alt=""/></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        <ul class="mobile-nav__contact list-unstyled">
            <li>
                <i class="fa fa-envelope"></i>
                <a href="javascript:void(0)"><?=$empresa['email_princ']?></a>
            </li>
            <li>
                <i class="fa fa-phone-alt"></i>
                <a href="tel:<?=$empresa['num_princ']?>"><?=$empresa['num_princ']?></a>
            </li>
        </ul><!-- /.mobile-nav__contact -->
        <div class="mobile-nav__top">
            <div class="mobile-nav__social">
                <?php
                if (strlen($empresa['tiktok'])>0){ ?>
                    <a  target="_blank" href="<?=$empresa['tiktok']?>"><i class="fab fa-tiktok"></i></a>
                    <?php
                }
                ?>
                <?php
                if (strlen($empresa['instagram'])>0){ ?>
                    <a  target="_blank" href="<?=$empresa['instagram']?>"><i class="fab fa-instagram"></i></a>
                    <?php
                }
                ?>
                <a  target="_blank" href="<?=$empresa['whatsapp']?>"><i class="fab fa-whatsapp"></i></a>
                <a  target="_blank" href="<?=$empresa['facebook']?>" ><i class="fab fa-facebook"></i></a>
                <a  target="_blank" href="<?=$empresa['linkedin']?>" ><i class="fab fa-linkedin"></i></a>
                <a  target="_blank" href="<?=$empresa['youtube']?>" ><i class="fab fa-youtube"></i></a>
            </div><!-- /.mobile-nav__social -->
        </div><!-- /.mobile-nav__top -->


    </div>
    <!-- /.mobile-nav__content -->
</div>

<div class="search-popup">
    <div class="search-popup__overlay search-toggler"></div>
    <!-- /.search-popup__overlay -->
    <div class="search-popup__content">
        <form action="#">
            <label for="search" class="sr-only">search here</label><!-- /.sr-only -->
            <input type="text" id="search" placeholder="Search Here..."/>
            <button type="submit" aria-label="search submit" class="thm-btn">
                <i class="icon-magnifying-glass"></i>
            </button>
        </form>
    </div>
    <!-- /.search-popup__content -->
</div>