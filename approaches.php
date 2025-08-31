<?php /* Template Name: Approach Page */ ?>
<?php get_header(); ?>

<section class="approch-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="approchText pr-lg-5">
                    <h1>A Comprehensive Process.</h1>
                    <p>We put you first, and that starts by listening. We get to know you and your goals to understand where you are today and where you want to be in the future. We have developed comprehensive solutions to meet your needs.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="dbp-sec">
    <div class="container">
        <div id="list-example" class="list-group">
            <h2>THE CONSIDERATE METHOD</h2>
            </div>
    </div>
</section>
<section class="dbp-inner-sec">
    <div class="container">
        <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example" tabindex="0">
            <div class="row" id="DBP">
                <div class="col-md-6 px-lg-5">
                    <div class="dbp-img">
                       <?php echo wp_get_attachment_image( '408' , 'full'); ?>
                    </div>
                </div>
                <div class="col-md-6 pr-lg-5">
                  <div class="dbpText">
                      <h2>Patient | Disciplined | Personalized.</h2>
                      <p>Building wealth is not a sprint; it is a marathon. You succeed by avoiding the big mistakes. We want you to feel confident in your financial future regardless of risk tolerance. That is why we take a disciplined approach with a long-term view.</p>
                      <div class="dbpInnerText">
                          <h3>Patient</h3>
                          <p>We believe that building a solid foundation of wealth takes time. Our approach forecasts a business's value multiple years in the future and allows us to take advantage of short-term price volatility.</p>
                      </div>
                      <div class="dbpInnerText">
                          <h3>Disciplined</h3>
                          <p>We do not trade on emotion. We base our recommendations on years of experience in portfolio management and investment research to craft sound strategies for each client.</p>
                      </div>
                      <div class="dbpInnerText">
                          <h3>Personalized</h3>
                          <p>We provide custom-tailored guidance. We forge personal relationships with each of our clients, allowing us to understand your individual goals, values, and risk tolerance so we can align our investment recommendations accordingly.</p>
                      </div>
                  </div>
                </div>
            </div>
            
        </div>
    </div>
</section> 

<section class="coverd-sec px-lg-5" id="Comprehensive" >
    <div class="container">
        <div data-bs-spy="scroll" data-bs-target="#list-example" data-bs-offset="0" class="scrollspy-example" tabindex="0">
        <div class="dbpCoverdText">
            <h4>The Perfect Ensemble For Your Financial Life.</h4>
            <p>An analysis of the whole you, built by detailed examinations of your financial well-being. We can create a comprehensive plan to improve your outcome by assembling a recommendation for each relevant topic.</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5> Retirement Planning </h5>
                    <p>Expertly analyze your resources to accomplish your objectives and live your chosen lifestyle.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5>  Investment Management  </h5>
                    <p>Optimize your investment portfolio so you feel comfortable and secure about your financial future.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5>  Estate and Trust Planning  </h5>
                    <p>Leave the legacy you wish. Ensure it goes where you want and minimizes potential taxes with an intelligent plan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5>  Tax Planning  </h5>
                    <p>Rely on an expert to incorporate tax reduction strategies to keep more of your hard-earned money.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5>  Business Owner Consulting  </h5>
                    <p>As an owner, you have more options for structuring your assets and income: succession planning, valuation, or ongoing analysis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5> Net Worth Analysis  </h5>
                    <p>Take an inventory of what you desire and need to have in the future.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5>  Education Goal Assessment  </h5>
                    <p>Learn what is needed to provide your family with their desired level of education.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5>  Health and Life Risk Review  </h5>
                    <p>Death or Health issues can emotionally and financially ruin your family. Make sure you protect your loved ones with a solid plan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="coverd-box">
                    <h5>Charitable Giving</h5>
                    <p>Help society while optimizing your giving to provide the most financial benefit to you and your family.</p>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<section class="integrated-sec integrated-sec-for-desktop" id="Integrated" style="background-image: url(<?php echo get_template_directory_uri() ?>/img/Business-woman.jpg);">
    <div class="container">
    <div class="container">
        <div class="row">
            <div class="offset-6"></div>
            <div class="col-md-6">
                <div class=" integratedText text-left">
                    <h2>A Focus on Business Owners.</h2>
                    <p>Business owners have unique needs, and we help with business valuations, succession planning, tax planning, and value creation.</p>
                    <a href="<?php echo get_site_url(); ?>/business-solutions" title = "Leran more about business solution" class="btn-primary business-solution-button"> Business Solutions </a>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<section class="integrated-sec integrated-sec-for-mobile">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="integratedText">
                    <?php echo wp_get_attachment_image( '410' , 'full'); ?>
                    <h2>A Focus on Business Owners.</h2>
                    <p>Business owners have unique needs, and we help with business valuations, succession planning, tax planning, and value creation.</p>
                    <a href="<?php echo get_site_url(); ?>/business-solutions" title = "business solution" class="btn-primary business-solution-button">Business Solutions </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--LETS CALENDER -SEC -->
<?php get_template_part( 'paritals/calendly_widgets'); ?>

<?php get_footer(); ?>