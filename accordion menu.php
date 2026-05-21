<?php
$acc = substr(uniqid(rand(), true), 5, 5);
$closeaccordion = get_sub_field('close_accordion');
 ?>

<?php if( get_sub_field('background') == 'dark' ) { ?>
  <section class="bg-h-darkgrey text-white font-title w-full py-16 lg:py-32 px-6 lg:px-20">
<?php } ?>
<?php if( get_sub_field('background') == 'white' ) { ?>
  <section class="bg-white font-title w-full py-16 lg:py-32 px-6 lg:px-20">
<?php } ?>
<?php if( get_sub_field('background') == 'grey' ) { ?>
  <section class="bg-h-lightgrey font-title w-full py-16 lg:py-32 px-6 lg:px-20">
<?php } ?>

  <div class="">

    <?php if( get_sub_field('title_layout') == 'centre' ) { ?>
      <div class="mb-8 lg:mb-16 text-center max-w-screen-lg mx-auto">
    <?php } ?>
    <?php if( get_sub_field('title_layout') == 'left' ) { ?>
      <div class="mb-8 lg:mb-16">
    <?php } ?>


      <?php if( get_sub_field('title') ): ?>
        <?php $title = get_sub_field('title'); ?>
        <h2 class="text-[30px] lg:text-[50px] 2xl:text-[60px] mb-4 leading-tight"><?php echo $title; ?></h2>
      <?php endif; ?>
      <?php if( get_sub_field('subtitle') ): ?>
        <?php $subtitle = get_sub_field('subtitle'); ?>
        <div class="inline-flex items-center">
          <span class="flex-none bg-h-orange h-[18px] w-[18px] rounded-full mr-4"></span>
          <span class="font-bold uppercase">
            <?php echo $subtitle; ?>
          </span>
        </div>
      <?php endif; ?>

    </div>

      <?php if( have_rows('accordion_item') ): ?>


        <?php $counter = 1; ?>

        <div class="<?php echo $acc; ?> acc mb-8 lg:mb-16">
          <?php while( have_rows('accordion_item') ): the_row();
              ?>

              <?php
              if( $closeaccordion && in_array('close', $closeaccordion) ) { ?>
                <div class="acc__card border-t border-white last:border-b">
                  <div class="acc__title flex justify-between items-center my-8 transition-all hover:text-h-orange">
                    <span class="text-[26px] lg:text-[32px] leading-tight"><?php the_sub_field('question'); ?></span>
                    <svg class="flex-none line" class="flex-none w-16 lg:w-auto" xmlns="http://www.w3.org/2000/svg" width="50" height="51.37" viewBox="0 0 50 51.37">
                      <g id="Group_6" data-name="Group 6" transform="translate(0.352)">
                        <line id="Line_7" data-name="Line 7" y2="51.37" transform="translate(24.99)" fill="none" stroke-width="3"/>
                        <line id="Line_8" data-name="Line 8" x1="50" transform="translate(-0.352 26.027)" fill="none" stroke-width="3"/>
                      </g>
                    </svg>
                  </div>
                  <div class="acc__panel font-body py-6 text-lg lg:text-[22px] 2xl:text-[26px] leading-relaxed wysiwyg">
                    <?php the_sub_field('answer'); ?>
                  </div>
                </div>
              <?php } else { ?>

                <?php if ( $counter == 1 ) { ?>
                  <div class="acc__card border-t border-white last:border-b">
                    <div class="acc__title flex justify-between items-center my-8 transition-all hover:text-h-orange active ">
                      <span class="text-[26px] lg:text-[32px] leading-tight"><?php the_sub_field('question'); ?></span>
                      <svg class="flex-none line" class="flex-none w-16 lg:w-auto" xmlns="http://www.w3.org/2000/svg" width="50" height="51.37" viewBox="0 0 50 51.37">
                        <g id="Group_6" data-name="Group 6" transform="translate(0.352)">
                          <line id="Line_7" data-name="Line 7" y2="51.37" transform="translate(24.99)" fill="none" stroke-width="3"/>
                          <line id="Line_8" data-name="Line 8" x1="50" transform="translate(-0.352 26.027)" fill="none" stroke-width="3"/>
                        </g>
                      </svg>
                    </div>
                    <div class="acc__panel font-body py-6 text-lg lg:text-[22px] 2xl:text-[26px] leading-relaxed wysiwyg" style="display: block;">
                      <?php the_sub_field('answer'); ?>
                    </div>
                  </div>
                <?php } else { ?>
                  <div class="acc__card border-t border-white last:border-b">
                    <div class="acc__title flex justify-between items-center my-8 transition-all hover:text-h-orange">
                      <span class="text-[26px] lg:text-[32px] leading-tight"><?php the_sub_field('question'); ?></span>
                      <svg class="flex-none line" class="flex-none w-16 lg:w-auto" xmlns="http://www.w3.org/2000/svg" width="50" height="51.37" viewBox="0 0 50 51.37">
                        <g id="Group_6" data-name="Group 6" transform="translate(0.352)">
                          <line id="Line_7" data-name="Line 7" y2="51.37" transform="translate(24.99)" fill="none" stroke-width="3"/>
                          <line id="Line_8" data-name="Line 8" x1="50" transform="translate(-0.352 26.027)" fill="none" stroke-width="3"/>
                        </g>
                      </svg>
                    </div>
                    <div class="acc__panel font-body py-6 text-lg lg:text-[22px] 2xl:text-[26px] leading-relaxed wysiwyg">
                      <?php the_sub_field('answer'); ?>
                    </div>
                  </div>
                <?php } ?>

              <?php } ?>





              <?php $counter++; // add one per row ?>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>

      <script>
      /* Accordion
      ================================================== */
      jQuery(function() {
        jQuery('.<?php echo $acc; ?> .acc__title').click(function(j) {

          var dropDown = jQuery(this).closest('.acc__card').find('.acc__panel');
          jQuery(this).closest('.acc').find('.acc__panel').not(dropDown).slideUp();

          if (jQuery(this).hasClass('active')) {
            jQuery(this).removeClass('active');
          } else {
            jQuery(this).closest('.acc').find('.acc__title.active').removeClass('active');
            jQuery(this).addClass('active');
          }

          dropDown.stop(false, true).slideToggle();
          j.preventDefault();
        });
      });
      </script>


    <?php if( get_sub_field('button_text') ): ?>
      <?php $buttontext = get_sub_field('button_text'); ?>
      <?php $buttonurl = get_sub_field('button_url'); ?>
      <div class="text-center">
        <a href="<?php echo $buttonurl; ?>" class="learn-more mt-8">
          <span class="circle" aria-hidden="true">
            <svg class="stroke-current" xmlns="http://www.w3.org/2000/svg" width="22.522" height="16.878" viewBox="0 0 22.522 16.878">
              <g id="Group_69" data-name="Group 69" transform="translate(2 14.049) rotate(-90)">
                <line id="Line_3" data-name="Line 3" y2="17.694" transform="translate(5.61 0)" fill="none"  stroke-linecap="round" stroke-width="4"/>
                <line id="Line_4" data-name="Line 4" x1="5.61" y1="5.61" transform="translate(0 12.083)" fill="none"  stroke-linecap="round" stroke-width="4"/>
                <line id="Line_5" data-name="Line 5" y1="5.61" x2="5.61" transform="translate(5.61 12.083)" fill="none"  stroke-linecap="round" stroke-width="4"/>
              </g>
            </svg>
          </span>
          <span class="button-text uppercase font-title tracking-widest font-bold text-[14px]"><?php echo $buttontext; ?></span>
        </a>
      </div>
    <?php endif; ?>

  </div>

</section>
