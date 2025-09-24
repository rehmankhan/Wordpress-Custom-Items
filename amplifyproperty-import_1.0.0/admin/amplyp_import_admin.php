<?php 
if(isset($_POST['im_hidden'])){
	if($_POST['im_hidden'] == 'import_property') {
		//Form data sent
		$amplyp_nr_manual = $_POST['amplyp_nr_manual'];
			update_option('amplyp_nr_manual', $amplyp_nr_manual);
		$report = amplyp_add_articles_to_db($amplyp_nr_manual);
		?>
		<div class="updated"><p><strong><?php _e("Property manually imported." ); echo"$report"; ?></strong></p></div>
		<?php
	}elseif($_POST['im_hidden'] == 'save_settings'){
		//Form data sent

		$amplyp_token = $_POST['amplyp_token'];
			update_option('amplyp_token', $amplyp_token);

		$amplyp_basepath = $_POST['amplyp_basepath'];
			update_option('amplyp_basepath', $amplyp_basepath);

		$amplyp_nr = $_POST['amplyp_nr'];
			update_option('amplyp_nr', $amplyp_nr);	

		if (isset($_POST['amplyp_crontype'])) {
   			 update_option('amplyp_crontype', sanitize_text_field($_POST['amplyp_crontype']));
		}

		?>
		<div class="updated"><p><strong><?php _e('Options saved.' ); ?></strong></p></div>
		<?php
	}
}
	// settings

	wp_enqueue_style(
        'myplugin-admin-styles',
        plugin_dir_url(__FILE__) . '/css/admin-styles.css',
        array(),
        '1.0.0'
    );

	$amplyp_token = get_option('amplyp_token');
	$amplyp_basepath = get_option('amplyp_basepath');
	$amplyp_nr = get_option('amplyp_nr');
    $amplyp_crontype = get_option('amplyp_crontype');
	// manual import
	$amplyp_nr_manual = get_option('amplyp_nr_manual');

  
?>
<div class="wrap">
<?php    echo "<h2>Apmlify Property Import</h2>"; ?>
<form name="im_form_settings" method="post" action="<?php echo str_replace( '%7E', '~', $_SERVER['REQUEST_URI']); ?>">
	<input type="hidden" name="im_hidden" value="save_settings">
    <table cellspacing="0" cellpadding="0" class="form-table" style="border:solid 1px #DFDFDF;max-width:100%;">
    	<tr>
        	<td colspan="2" style="padding:2px 5px;color:#FFFFFF;border-bottom:solid 1px #DFDFDF;background-color:#001486;"><?php    echo "<b>" . __( 'Settings', 'im_trdom' ) . "</b>"; ?></td>
        </tr><tr>
        	<td width="50%" style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("API Auth Token:<br/><span style='color:#999999;font-size:8pt;'>provided by Amplify</span>" ); ?></td>
            <td width="50%" style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><input type="text" name="amplyp_token" value="<?php echo $amplyp_token; ?>" size="50"></td>
        </tr>
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("API Base Path: " ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><input type="text" name="amplyp_basepath" value="<?php echo $amplyp_basepath; ?>" size="50" ></td>
        </tr>
		<!--<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Location: " ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">
				<select name="im_location">
    				<option <?php if($im_location=="nl"){ echo "selected"; } ?> value="nl">NL</option>
                    <option <?php if($im_location=="uk"){ echo "selected"; } ?> value="uk">UK</option>
                    <option <?php if($im_location=="de"){ echo "selected"; } ?> value="de">DE</option>
   				</select></td>
        </tr>-->
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Number of Property Import: " ); ?></td>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><input type="text" name="amplyp_nr" value="<?php echo $amplyp_nr; ?>" size="50" ></td>
        </tr>
		
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Syncronize Property Cron Import: " ); ?></td>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">
				Weekly:<input type="radio" name="amplyp_crontype" value="weekly" <?php checked($amplyp_crontype, 'weekly'); ?> > 
				Daily : <input type="radio" name="amplyp_crontype" value="daily" <?php checked($amplyp_crontype, 'daily'); ?> ></td>
        </tr>
	
		<!--<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Article status: <br/><span style='color:#999999;font-size:8pt;'>For linking to posts from newsletters and/or social media, posts have to be published!</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><select name="im_status">
                    <option <?php if($im_status=="publish"){ echo "selected"; } ?> value="publish">publish</option>
                    <option <?php if($im_status=="draft"){ echo "selected"; } ?> value="draft">draft</option>
                </select></td>
        </tr>       
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Article source<br/><span style='color:#999999;font-size:8pt;'>Add source information to article</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">       
           		<input type="radio" name="im_source" <?php if($im_source=="yes"){ echo "checked"; } ?> value="yes" id="im_source_0"/><label for="im_source_0">Yes</label> &nbsp; 
           		<input type="radio" name="im_source" <?php if($im_source=="no"){ echo "checked"; } ?> value="no" id="im_source_1"/><label for="im_source_1">No</label> 
			</td>
        </tr>
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Import images<br/><span style='color:#999999;font-size:8pt;'>Adds featured image to article</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">       
           		<input type="radio" name="im_importimage" <?php if($im_importimage=="yes"){ echo "checked"; } ?> value="yes" id="im_importimage_0"/><label for="im_importimage_0">Yes</label> &nbsp; 
           		<input type="radio" name="im_importimage" <?php if($im_importimage=="no"){ echo "checked"; } ?> value="no" id="im_importimage_1"/><label for="im_importimage_1">No</label>
			</td>
        </tr>
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Auto update article<br/><span style='color:#999999;font-size:8pt;'>Automatically updates content for latest posts</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">       
           		<input type="radio" name="im_autoupdate" <?php if($im_autoupdate=="yes"){ echo "checked"; } ?> value="yes" id="im_autoupdate_0"/><label for="im_autoupdate_0">Yes</label> &nbsp; 
           		<input type="radio" name="im_autoupdate" <?php if($im_autoupdate=="no"){ echo "checked"; } ?> value="no" id="im_autoupdate_1"/><label for="im_autoupdate_1">No</label>
			</td>
        </tr>
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Use of categories: <br/><span style='color:#999999;font-size:8pt;'>Select an option</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">       
            	<input type="radio" name="im_cat_option" <?php if($im_cat_option=="im_cats"){ echo "checked"; } ?> value="im_cats" id="im_cats_0"/><label for="im_cats_0">Informanagement categories</label><br/>
                <input type="radio" name="im_cat_option" <?php if($im_cat_option=="own_cats"){ echo "checked"; } ?> value="own_cats" id="im_cats_2"/><label for="im_cats_1">Own category:</label><br/>
                <select name="im_own_cat" style="margin-left:20px;">
                	<option value=""> </option>
<?php     
                    $categories = get_categories( array(
                        'orderby'    => 'name',
                        'parent'     => 0,
						'hide_empty' => 0
                    ) );
					foreach ( $categories as $category ) {
						if($im_own_cat == $category->term_id){
							$selected = ' selected';
						}else{
							$selected = '';
						}
						printf( '                	<option value="%1$u"%2$s>%3$s</option>',
							esc_attr( $category->term_id ),
							$selected,
							esc_html( $category->name )
						);
						print("\n");
					}        
?>
                </select><br/>
                <input type="radio" name="im_cat_option" <?php if($im_cat_option=="no_cats"){ echo "checked"; } ?> value="no_cats" id="im_cats_1"/><label for="im_cats_2">Don't link any category</label></td>
        </tr>       
		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Author: <br/><span style='color:#999999;font-size:8pt;'>Select an option</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">       
                <select name="im_author" style="margin-left:0px;">
<?php     
					$users = get_users( array( 
						'role__in' => array( 'administrator', 
											 'editor', 
											 'author' ),
						'order_by' => 'ID'
					) );
					// Array of WP_User objects.
					foreach ( $users as $user ) {
						if($im_author == $user->ID){
							$selected = ' selected';
						}else{
							$selected = '';
						}
						printf( '                	<option value="%1$u"%2$s>%3$s</option>',
							esc_attr( $user->ID ),
							$selected,
							esc_html( $user->display_name )
						);
						print("\n");
					}
?>
                </select>
        </tr>       
<?php /*		<tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("[BETA] Post Type: <br/><span style='color:#999999;font-size:8pt;'>Select an option</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;">       
                <select name="im_post_type" style="margin-left:0px;">
                	<option value="post">Default WordPress Post/Article</option>
<?php     
					// Get post types
					$args       = array(
						'_builtin' => false
					);
					$post_types = get_post_types( $args, 'objects' );
					// Array of WP_User objects.
					foreach ( $post_types as $post_type_obj ) {
						$labels = get_post_type_labels( $post_type_obj );
						$singular_name = strtolower( $post_type_obj->labels->singular_name );
						if($im_post_type == $singular_name ){
							$selected = ' selected';
						}else{
							$selected = '';
						}
						echo $ingular_name;
						printf( '                	<option value="%1$s"%2$s>%3$s</option>',
							esc_attr( $singular_name ),
							$selected,
							esc_html( $labels->name )
						);
						print("\n");
					}
?>
                </select>
        </tr>
*/ ?>		<tr>
        	<td colspan="2" style="padding:2px 5px;color:#FFFFFF;border-bottom:solid 1px #DFDFDF;background-color:#CC0000;"><?php    echo "<b>" . __( 'Forms Settings', 'im_trdom' ) . "</b> &nbsp; [im_register] &nbsp; [im_login]"; ?></td>
        </tr><tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("iFrame width:</br><span style='color:#999999;font-size:8pt;'>i.e. 500</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><input type="text" name="im_width" value="<?php echo $im_width; ?>" size="2"></td>
        </tr><tr>
        	<td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("iFrame height:</br><span style='color:#999999;font-size:8pt;'>i.e. 700</span>" ); ?></td>
            <td style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><input type="text" name="im_height" value="<?php echo $im_height; ?>" size="2"></td>
        </tr><tr>
        	<td colspan="2" style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;background-color:#F1F1F1;">&nbsp;</td>
        </tr>-->
    </table>
	<p class="submit">
	<input type="submit" name="Submit" value="<?php _e('Save settings', 'im_trdom' ) ?>" />
	</p>
</form>

<form name="im_form_import_inactive" method="post" action="<?php echo str_replace( '%7E', '~', $_SERVER['REQUEST_URI']); ?>">
	<input type="hidden" name="im_hidden" value="import_property">
    <table cellspacing="0" cellpadding="0"  class="form-table" style="border:solid 1px #DFDFDF;max-width:100%;">
    	<tr>
        	<td colspan="2" style="padding:2px 5px;color:#FFFFFF;border-bottom:solid 1px #DFDFDF;background-color:#001486;"><?php    echo "<b>" . __( 'Manual import', 'im_trdom' ) . "</b>"; ?></td>
        </tr><tr>
        	<td width="50%" style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><?php _e("Number of Property: " ); ?></td>
        	<td width="50%" style="padding:2px 5px;border-bottom:solid 1px #DFDFDF;"><input type="text" name="amplyp_nr_manual" value="<?php echo $amplyp_nr_manual; ?>" size="2"></td>
        </tr>
    </table>
	<p class="submit">
	<input type="submit" name="Submit" value="<?php _e('Import property', 'im_trdom' ) ?>" />
    <!--<button>Import Property</button>-->
	</p>
</form>
<!--<div class="Shortcode-section" >
	<div  style="padding:2px 5px;color:#FFFFFF;border-bottom:solid 1px #DFDFDF;background-color:#001486;"><bold>Shortcode Guide:</bold></div>
<p>
[property_media_list]
</p>
</div>-->
