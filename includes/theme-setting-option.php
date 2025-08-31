<?php
//theme option setting
add_action('admin_menu', 'my_wp_set_page');

function my_wp_set_page()
{
  add_menu_page(
    'Theme options',
    'Theme options',
    'manage_options',
    'theme_settings',
    'my_wp_the_page',
    'dashicons-admin-links',
    40
  );
}
//CALLING THE FUNCTION


function my_wp_the_page()
{
  ?>
  <link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/css/bootstrap.min.css">
  <legend style="background: #2271b1;color: #fff;padding: 15px 30px;margin-bottom: 60px;margin-top: 10px;padding-right: 85px;max-width: 99%;">Social media linked accounts</legend>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <form method="post" action="options.php" enctype="multipart/form-data">
          <?php settings_fields('theme_settings'); ?>
          <?php $options = get_option('theme_settings'); ?>
          <?php if (isset($_REQUEST) && @$_REQUEST['settings-updated']) : ?>
            <div class="updated">
              <p><strong class="alret">
                  <?php _e('Options saved'); ?>
                </strong></p>
            </div>
          <?php endif; ?>

          <div class="the-container">

            <div id="social" class="container tab-pane fade active show"><br>
              <fieldset>
                <h3 class="mb-4 pb-4">Social Media Links</h3>
                <?php
                $social_arr = ['facebook', 'twitter', 'linkedin', 'youtube', 'instagram', 'tiktok'];
                foreach ($social_arr as $social) : ?>
                  <div class="form-group form_builder_row facebook_container row">

                    <div class="col-md-2 form_builder_col">
                      <label class="control-label <?php echo $social; ?>" for="<?php echo $social; ?>" style="text-transform:capitalize;">
                        <?php echo $social; ?>:</label>

                    </div>

                    <div class="col-md-6 form_builder_col">
                      <input type="text" class=" form_builder_field form-control input-text field_<?php echo $social; ?>" id="<?php echo $social; ?>" name="theme_settings[<?php echo $social; ?>]" value="<?php echo $options[$social]; ?>" placeholder="<?php echo $social; ?>">

                    </div>
                  </div>
                <?php endforeach; ?>
              </fieldset>
            </div>
<hr>
            <div id="links" class="container tab-pane fade active show"><br>
              <fieldset>
                <h3 class="mb-4 pb-4">Top Bar </h3>
                <?php
$options = get_option('theme_settings');
$hide_topbar = isset($options['hide_topbar']) ? $options['hide_topbar'] : false;
?>

<div class="hide_topbar form-group form_builder_row facebook_container row">
  <div class="col-md-2 form_builder_col">
    <label class="control-label" for="topbar-toggle">Hide Topbar:</label>
  </div>
  <div class="col-md-6 form_builder_col">
    <input type="checkbox" id="topbar-toggle" name="theme_settings[hide_topbar]" value="1" <?php checked('1', $hide_topbar); ?>>
  </div>
</div>
<?php $other_links = ['topbar_title','topbar_url' ];
foreach ($other_links as $link) : ?>


                <div class="form-group form_builder_row facebook_container row">

<div class="col-md-2 form_builder_col">
  <label class="control-label <?php echo $link; ?>" for="<?php echo $link; ?>" style="text-transform:capitalize;">
    <?php echo $link; ?>:</label>

</div>

<div class="col-md-6 form_builder_col">
  <input type="text" class=" form_builder_field form-control input-text field_<?php echo $link; ?>" id="<?php echo $link; ?>" name="theme_settings[<?php echo $link; ?>]" value="<?php echo $options[$link]; ?>" placeholder="<?php echo $link; ?>">
</div>



        </div>

        <?php endforeach; ?>

              </fieldset>
            </div>
			  <hr>
        <div id="links" class="container tab-pane fade active show"><br>
    <fieldset>
        <h3 class="mb-4 pb-4">Why Hire page Button section</h3>
        <?php
        $why_hire_arr = [
            'why_hire_title',
            'why_hire_button_label',
            'why_hire_button_url',
            'Hide Why Hire', // Add the key for the checkbox input
        ];

        foreach ($why_hire_arr as $why_hire_key) : ?>
            <div class="form-group form_builder_row facebook_container row">
                <div class="col-md-2 form_builder_col">
                    <label class="control-label <?php echo $why_hire_key; ?>" for="<?php echo $why_hire_key; ?>" style="text-transform:capitalize;">
                        <?php echo $why_hire_key; ?>:</label>
                </div>
                <div class="col-md-6 form_builder_col">
                    <?php if ($why_hire_key === 'Hide Why Hire') : ?>
                        <input type="checkbox" class="form_builder_field form-control input-checkbox field_<?php echo $why_hire_key; ?>" id="<?php echo $why_hire_key; ?>" name="theme_settings[<?php echo $why_hire_key; ?>]" <?php echo (isset($options[$why_hire_key]) && $options[$why_hire_key] === 'on') ? 'checked' : ''; ?>>
                    <?php else : ?>
                        <input type="text" class="form_builder_field form-control input-text field_<?php echo $why_hire_key; ?>" id="<?php echo $why_hire_key; ?>" name="theme_settings[<?php echo $why_hire_key; ?>]" value="<?php echo isset($options[$why_hire_key]) ? $options[$why_hire_key] : ''; ?>" placeholder="<?php echo $why_hire_key; ?>">
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </fieldset>
</div>

        <hr>
			   <div id="links" class="container tab-pane fade active show"><br>
              <fieldset>
                <h3 class="mb-4 pb-4">Disclosure Page </h3>
				<?php 
						$form_url = 'form_adv_url' ?>
					<div class="form-group form_builder_row facebook_container row">
						<div class="col-md-2 form_builder_col">
						  <label class="control-label <?php echo $form_url; ?>" for="<?php echo $form_url; ?>" style="text-transform:capitalize;">
							<?php echo $form_url; ?>:</label>
						</div>
						<div class="col-md-6 form_builder_col">
					 	 	<input type="text" class=" form_builder_field form-control input-text field_<?php echo $form_url; ?>" id="<?php echo $form_url; ?>" name="theme_settings[<?php echo 									$form_url;?>]" value="<?php echo $options[$form_url]; ?>" placeholder="<?php echo $form_url; ?>">
						</div>
				 	</div>
			</fieldset>
            </div>
          </div>
						<p class="mt-4">
							<input name="theme_settings[submit]" id="submit" value="Save Changes" type="submit" class="button button-primary btn-md ml-3">
						</p>
        </form>
      </div>
    </div>
  </div>
<?php } ?>
<?php
//REGISTERING SETTINGS AND FIELDS
function register_settings_and_fields()
{
  register_setting('theme_settings', 'theme_settings');
}

add_action('admin_init', 'register_settings_and_fields');

?>
