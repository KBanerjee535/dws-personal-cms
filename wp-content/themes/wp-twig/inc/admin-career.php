<?php
// admin setting page.
function wp_twig_my_admin_menu() {
	add_menu_page(
		__( 'Job Application', 'wp_twig' ),
		__( 'Job Application', 'wp_twig' ),
		'manage_options',
		'subscription-order-list-page',
		'wp_twig_my_admin_page_contents',
		'dashicons-schedule',4
	);
}

add_action( 'admin_menu', 'wp_twig_my_admin_menu' );

function wp_twig_my_admin_page_contents() {
?>
<?php

MailUser::generateMail();

?>
<div class="joblist-wrapper">
			<h1 style="
    font-size: 35px;
    color: #23282d;
    font-family: Arial;
    line-height: 2;
    text-align:center;
">Job Application List</h1>

	<div class="action-block">
		<?php
			//$result = $wpdb->get_results("SELECT * FROM wp_jobapplication ORDER BY id DESC LIMIT $start_from, $limit");
			$jobs = get_post_type('careers');
			$args = array(
			    'post_type'=> 'careers',
			    'order'    => 'ASC'
			);
			echo "<select id='job-title-box'> <option value='0'> job </option>";
			$the_query = new WP_Query( $args );
			if($the_query->have_posts() ) :
			    while ( $the_query->have_posts() ) :
			       $the_query->the_post();
			       echo "<option value=".get_the_id()."> ".get_the_title()."</option>";
			    endwhile;
			    wp_reset_postdata();
			else:
			endif;
			echo "</select>";

		?>
	<label>Start Date</label> <input type="text" name="start_date" id="start_date">
	<label>End Date</label> <input type="text" name="start_date" id="end_date">
    <button type="button" id="joblist-filter">Filter</button>
    <span class="error-message"> </span>
	</div>
<div class="job-listing-table">
<table class="wp-list-table widefat fixed striped posts">
		<thead>
		<tr>
<!-- 			<th>SL No.</th>
 -->		<th>Add to<br> mail list</th>
			<th>Date(Y-m-d)</th>
			<th>Job Title</th>
			<th>Name</th>
			<th>Phone</th>
			<th>Fb Email</th>
			<th>Fb Name</th>
			<th>CV</th>
			<th>Message</th>
			<th>Delete</th>
		</tr>
	</thead>
<?php
global $wpdb;
$table_name = $wpdb->prefix . 'jobapplication';

if (isset($_GET['delete_id'])) {
 $delete_id = (int) $_GET['delete_id'];
  $result = $wpdb->delete( $table_name, array( 'ID' => $delete_id ), array( '%d' ) );
  if ($result){
      echo "Applicant deleted successfully";
      echo "<BR>";
  } else {
      echo "Applicant already Deleted";
  }
}


$limit = 10;
if (isset($_GET["jobpage"])) {
	$pn  = $_GET["jobpage"];
}
else {
	$pn=1;
};
$start_from = ($pn-1) * $limit;

$result = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC LIMIT $start_from, $limit");

foreach($result as $k=>$joblist){
?>
  <tr>
    <!-- <td><?php //echo $k+1 ?></td> -->
		<td> <span class="dashicons dashicons-admin-page"></span> <input type="checkbox" name="application-list-addition" id="<?php echo $joblist->fb_email; ?>"/> </td>

    <td><?php echo $joblist->time; ?></td>
		<td><?php echo get_the_title($joblist->postId); ?></td>
		<td><?php echo $joblist->name; ?></td>
		<td><?php echo $joblist->phone; ?></td>
		<td><?php echo $joblist->fb_email; ?></td>
		<td><?php echo $joblist->fb_name; ?></td>
		<td><a href="<?php echo $joblist->cvPath ?>">View</a></td>
		<td><?php echo $joblist->message; ?></td>
		<td><a class="delete-job-link" href='<?php echo get_admin_url().'admin.php?page=subscription-order-list-page&delete_id='.$joblist->id ?>'>Delete</a></td>
  </tr>
	<?php
	}
	?>
	</table>
	<ul class="pagination">
      <?php
        $total_records = $wpdb->query("SELECT id FROM $table_name");
        // $total_records = $row[0];

        // // Number of pages required.
        $total_pages = ceil($total_records / $limit);
        $pagLink = "";
        for ($i=1; $i<=$total_pages; $i++) {
          if ($i==$pn) {
              $pagLink .= '<li class="active"><a href="'.get_admin_url().'admin.php?page=subscription-order-list-page&jobpage='.$i.'">'.$i.'</a>';
          }
          else  {
              $pagLink .= '<li><a href="'.get_admin_url().'admin.php?page=subscription-order-list-page&jobpage='.$i.'">'.$i.'</a>';
          }
        };
        echo $pagLink;
      ?>
      </ul>
          </div>
      </div>

  <?php
} ?>
