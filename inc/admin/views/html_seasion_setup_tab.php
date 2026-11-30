<?php  
/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    cb-pdp-schedule
 * @subpackage cb-pdp-schedule/admin/partials
 */
    $date1 =  strtotime('first saturday of april ');
    $date2=   strtotime('last sunday of november ');  
    $rest_request = new WP_REST_REQUEST( 'GET', '/cloud_base/v1/calendar' ) ;  
    $rest_request->set_query_params(array('session_start'=> 1));
    $rest_response = rest_do_request( $rest_request);
    $server = rest_get_server();
    $data = $server->response_to_data( $rest_response, false );

	$sdate = $data[0]->calendar_date ;    
    if($sdate  == null ){
    	$session1Start =  date('Y-m-d', $date1 );
	} else {
		$session1Start = $sdate ;
	}
    $session3End =  date('Y-m-d', $date2 );     
    $sessionduration = ($date2 - $date1)/60/60/24/3 ;
    
    $rest_request->set_query_params(array('session_start'=> 2));
    $rest_response = rest_do_request( $rest_request);
    $server = rest_get_server();
    $data = $server->response_to_data( $rest_response, false );

	$sdate = $data[0]->calendar_date ;       
    if($sdate  == null ){
    	$session2Start =  date('Y-m-d', strtotime( $session1Start. '+' .  (int)$sessionduration . 'days'));  
	} else {
		$session2Start = $sdate ;
	}  
	
    $rest_request->set_query_params(array('session_start'=> 3));
    $rest_response = rest_do_request( $rest_request);
    $server = rest_get_server();
    $data = $server->response_to_data( $rest_response, false );

	$sdate = $data[0]->calendar_date ;       
    if($sdate  == null ){
    	$session3Start =  date('Y-m-d', strtotime( $session1Start. '+' .   (int)$sessionduration*2 . 'days'));  
	} else {
		$session3Start = $sdate ;
	}  	
	
//    $session2Start =  date('Y-m-d', strtotime( $session1Start. '+' .  (int)$sessionduration . 'days'));    
//    $session3Start =  date('Y-m-d', strtotime( $session1Start. '+' .   (int)$sessionduration*2 . 'days'));  

?>

<SCRIPT LANGUAGE="JavaScript" ID="js1">
		var cal = new CalendarPopup();
	 </SCRIPT>
<head>
<br>
 <div style="display:inline-block"  align:left>
<h3 align:left>Setup Sessions</h3>

<p style="max-width:600px;">
Start by selecting the trades(Tow pilot, Instructor, Field Manager) that are needed on the selected
days of the week. Also select "OFF" for those trades that are necessary in the Off session(winter).
Click on "Update Daily" this will save your day/trade preferences but will not update the calendar. These
settings will be saved year after year.
</p>
<p style="max-width:600px;">
Next: Verify the session Start and End dates. Suggestions are calculated, but because of yearly calendar
differences, we may need to adjust these dates. </p>
<p style="max-width:600px;">
When satisfied with the dates press "Update Year" this may take a few seconds to complete. It is generating 
a table for every day of the year and a table for field duty days we need filled. Dates from January 1st to 
"Session 1 Start" and from "Session 3 End" to January 31st of the net year are treated as "OFF session" or session "0"." We normally do
not schedule Field Managers or AFMs, but we may schedule Tow pilots and Instructors if we feel the weather is favorable. </p>
<p style="max-width:600px;">
"Update Year" can be run multiple times to fill in missed requirements. However it can not remove anything. Once
entered it can only be removed directly in the database. (And we don't want to do that!) Also it only works for
THIS year. It can not generate a calendar for next year. However as when the previous year is generated it extends 
to the end of January of the following year. You have the entire month of January to figure out we need for the new year. 
</p>
<p style="max-width:600px;">
Dates that are outside of normal scheduling, such at holidays or Encampment Week can be added, one at a time,
with the "Add Holiday" feature. Selet the date, trades required for that day and press "Add Holiday."
</p>
<p  style="max-width:600px;">You should disable all sessions at the bottom when creating the calendar for the new year. 
Uncheck all three session and press "Enable Sessions" Enable Session one at a time as directed by the Operations Manager. 

</p>	
	<form action="admin-post.php" method="post" id="schedule_setup" align ="left">
		<input type="hidden" name=action value="schedule_setup">
    		<?php  			
    		if( current_user_can( 'manage_options' ) ) {	
	
 				echo '<hr>';    
 				echo('<i>Select "OFF" to select trade to be scheduled for the "Off seasion"(winter).</i>') ;    		 
				$weekly_options =  get_option('cloudbase_tp_weekly' ) ; 
	// cloudbase_tp_weekly  is a two dimential array. each row is a trade 
	// each column is a day fo the week, except for the last column which is a flag indicating that 
	// trade and week days should be carried through the winter "off" (session 0).  			

         		$weekarray = array ('Sun', 'Mon', 'Tue', 'Wed', 'Thur', 'Fri', 'Sat', 'OFF' ); 

				global $wpdb;
 				$table_trade =  $wpdb->prefix . 'cloud_base_trades';
				$sql='SELECT * FROM ' . $table_trade;
				$trade_object = $wpdb->get_results($sql); 
				$tradearray  = array();
				foreach ($trade_object as $trade ){
					array_push($tradearray, $trade->trade);  //array_push($tradearray, $trade->id=>$trade->trade);
				}
				$numb_trades = sizeof( $tradearray);     		
				for($j=0; $j < $numb_trades; $j++ ){  
					if ( isset($weekly_options[$j])) { 
				  		$tp_options = $weekly_options[$j]; // note 
				  	} else {
				  		foreach ($trade_object as $trade ){
							array_push($tp_options , '0');  
						}
				  	}				  		
           			echo '<br><h4>'. $tradearray[$j].' Schedule: </h4>';         		
 					for( $i = 0; $i<= 7; $i++ ){
          				echo '<dd id="rr-element" class="hform2">
   							<label for="tpschedule['.$i.']">';
    						if ( $tp_options[$i] == '1' )	{
       							echo '<input type="checkbox" value="1" id="weekschedule['.$j.'][ '.$i.']" name="weekschedule['.$j.']['.$i.']" checked/>';
       						} else {
       							echo '<input type="checkbox" value="1" id="weekschedule['.$j.'][ '.$i.']" name="weekschedule['.$j.']['.$i.']"/>';
      						}      						
     					echo $weekarray[$i].'</label></dd>';
 					}	  					  
 				     echo '<br>';
 				 }								  				 
				submit_button('Update Daily', 'primary', 'selection', true);
				echo '<hr>';    
				// Session 1 start date
         		echo '<div class="hform"><label for session1Start>Session 1 Start:</label>';
          		echo '<input type="date" id="session1Start" name="session1Start" value="' . $session1Start . '"></div>';
// Session 2 start date
         		echo '<div class="hform"><label for session2Start>Session 2 Start:</label>';
          		echo '<input type="date" id="session2Start" name="session2Start" value="' . $session2Start . '"></div>';
// Session 3 start date
         		echo '<div class="hform"><label for session2Start>Session 3 Start:</label>';
          		echo '<input type="date" id="session3Start" name="session3Start" value="' . $session3Start . '"></div>';                                          
// Session 3 end date
         		echo '<div class="hform"><label for session3Start>Session 3 End:</label>';
          		echo '<input type="date" id="$session3end" name="session3end" value="' . $session3End  . '"></div><br><br>';   
// days of week for scheduling 
 				submit_button('Update Year', 'primary', 'selection', true);	
										  	         		            		         	          		        		
     		}
     		wp_nonce_field('schedule_page');  
     		$i=-1;

         		echo '<hr><label for Individualdatest>Add Holiday:</label>';
          		echo '<input type="date" id="editdates" name="editdates" value="">';
       			echo '<p>Select the trades to be scheduled for the holiday.';
       		
			  		foreach ($trade_object as $trade ){
				  			$i++;
				  		
	           		echo '<dd id="rr-element" class="hform">
   						<label for=' . $trade->role . '> 
      						<input type="checkbox" value="1" id=" ' .$trade->role .'" name="holiday['.$i.']">
    							 ' .$trade->trade .'  </label>  </dd>';	  			  			
					}      		
       					      		          		
				submit_button('Add Holiday', 'primary', 'selection', true);		         		
				$enabled = get_option('cloudbase_enabled_sessions', false );		
           		echo '<hr><dd id="rr-element" class="hform">
   						<label for="enablesession[0]">';
  						if ( $enabled[0] == '1' )	{
       							echo '<input type="checkbox" value="1" id="enablesession[0]" name="enablesession[0]" checked/>';
       						} else {
       							echo '<input type="checkbox" value="1" id="enablesession[0]" name="enablesession[0]"/>';
      						}   
     						echo '	Session 1
  							 </label>
					  </dd>';
           		echo '<dd id="rr-element" class="hform">
  						<label for="enablesession[1]">';
  						if ( $enabled[1] == '1' )	{
       							echo '<input type="checkbox" value="1" id="enablesession[1]" name="enablesession[1]" checked/>';
       						} else {
       							echo '<input type="checkbox" value="1" id="enablesession[1]" name="enablesession[1]"/>';
      						}   
     						echo '	Session 2
  							 </label>
					  </dd>';
            	echo '<dd id="rr-element" class="hform">
   						<label for="holfm-">
 						<label for="enablesession[2]">';
  						if ( $enabled[2] == '1' )	{
       							echo '<input type="checkbox" value="1" id="enablesession[2]" name="enablesession[2]" checked/>';
       						} else {
       							echo '<input type="checkbox" value="1" id="enablesession[2]" name="enablesession[2]"/>';
      						}   
     						echo '	Session 3
  							 </label>
					  </dd><br>';     		          		
				submit_button('Enable Sessions', 'primary', 'selection', true);				
 	   	?> 		
		</form>  	
			
</div>

