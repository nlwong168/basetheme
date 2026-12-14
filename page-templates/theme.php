<?php
/* Template Name: Template Theme Page */

get_header();
?>

<section class="theme-page" data-theme="listing">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="heading">
                    <h1><?php the_title(); ?></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 col-xl-4">
                <span class="theme__header">Color Palette</span>
                <div class="theme__color">
                    <?php //Primary Color  
                    ?>
                    <div class="theme__color--item">
                        <span class="theme__color--circle" style="background: var(--bs-primary)"></span>
                        <span class="theme__color--text">
                            <span class="theme__subtext">Primary</span>
                            Regal Blue
                        </span>
                        <span class="theme__color--hex">#12355B</span>
                    </div>
                    <?php //Secondary Color  
                    ?>
                    <div class="theme__color--item">
                        <span class="theme__color--circle" style="background: var(--bs-secondary)"></span>
                        <span class="theme__color--text">
                            <span class="theme__subtext">Secondary</span>
                            Andouille
                        </span>
                        <span class="theme__color--hex">#B5843A</span>
                    </div>
                    <?php //Background Color
                    ?>
                    <div class="theme__color--item">
                        <span class="theme__color--circle" style="background: var(--bs-bg)"></span>
                        <span class="theme__color--text">
                            <span class="theme__subtext">BG Color</span>
                            White
                        </span>
                        <span class="theme__color--hex">#ffffff</span>
                    </div>
                    <?php //Surface Color
                    ?>
                    <div class="theme__color--item">
                        <span class="theme__color--circle" style="background: var(--bs-surface)"></span>
                        <span class="theme__color--text">
                            <span class="theme__subtext">Surface Color</span>
                            Alice Blue
                        </span>
                        <span class="theme__color--hex">#F2F5F8</span>
                    </div>
                    <?php //Text Color  
                    ?>
                    <div class="theme__color--item">
                        <span class="theme__color--circle" style="background: var(--bs-text)"></span>
                        <span class="theme__color--text">
                            <span class="theme__subtext">Text Color</span>
                            Dark Slate Blue
                        </span>
                        <span class="theme__color--hex">#1C2430</span>
                    </div>
                    <?php //Muted Color  
                    ?>
                    <div class="theme__color--item">
                        <span class="theme__color--circle" style="background: var(--bs-muted)"></span>
                        <span class="theme__color--text">
                            <span class="theme__subtext">Muted Color</span>
                            Slate Blue
                        </span>
                        <span class="theme__color--hex">#4A5563</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-8">
                <span class="theme__header">Typography</span>
                <div class="theme__font">
                    <div class="theme__font--size">
                        <h1>Heading 1
                    </div>
                    <span>[add font styles for header]</span>
                </div>
            </div>
        </div>
    </div>
    </div>
    <hr />
    <div class="container">
        <div class="row">
            <div class="col-12">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
</section>


<?php
get_footer();
?>