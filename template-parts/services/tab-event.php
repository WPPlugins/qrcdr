<?php
/**
 * Event tab
 *
 * @since  1.0.0
 *
 * @category  WordPress_Plugin
 * @package   QrCdr
 * @author    Nicola Franchini
 * @link      http://veno.es
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


$qrcdr_activesection = '.qrcdr-event' == $getsection ? ' show active' : '';
?>
<div data-qrcdr-section="event" class="qrcdr-event tab-pane fade qrcdr-event<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-event-<?php echo esc_attr( $form_id ); ?>">
<div class="qrcdr-tab-container">

	<h4><?php esc_html_e( 'Event', 'qrcdr' ); ?></h4>
	<div class="row" style="position: relative">
		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Event title', 'qrcdr' ); ?></label>
			<input type="text" name="eventtitle" class="form-control" required="required">
		</div>
		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Location', 'qrcdr' ); ?></label>
			<input type="text" name="eventlocation" class="form-control">
		</div>

			
		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Start time', 'qrcdr' ); ?></label>
			<input type="text" class="form-control qrcdr-datepicker" data-timestamp="#eventstarttime-<?php echo esc_attr( $form_id ); ?>" placeholder="Select Date.." autocomplete="off"/>
			<input type="hidden" name="eventstarttime" id="eventstarttime-<?php echo esc_attr( $form_id ); ?>" class="get-timestamp" autocomplete="off">
		</div>
		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'End time', 'qrcdr' ); ?></label>
			<input type="text" class="form-control qrcdr-datepicker" data-timestamp="#eventend-<?php echo esc_attr( $form_id ); ?>" placeholder="Select Date.." autocomplete="off"/>
			<input type="hidden" name="eventendtime" id="eventend-<?php echo esc_attr( $form_id ); ?>" class="get-timestamp" autocomplete="off">
		</div>
<?php
/*
		<div class="col-sm-6 form-group dominus">
			<label><?php esc_html_e( 'Start time', 'qrcdr' ); ?></label>
			<input type="text" class="form-control datetimepicker-input" id="eventstart-<?php echo esc_attr( $form_id ); ?>" data-timestamp="#eventstarttime-<?php echo esc_attr( $form_id ); ?>" required="required" autocomplete="off"/>
			<input type="hidden" name="eventstarttime" id="eventstarttime-<?php echo esc_attr( $form_id ); ?>" class="get-timestamp" autocomplete="off">
		</div>

		<div class="col-sm-6 form-group dominus">
			<label><?php esc_html_e( 'End time', 'qrcdr' ); ?></label>
			<input type="text" class="form-control datetimepicker-input" id="eventend-<?php echo esc_attr( $form_id ); ?>" data-timestamp="#eventendtime-<?php echo esc_attr( $form_id ); ?>" autocomplete="off"/>
			<input type="hidden" name="eventendtime" id="eventendtime-<?php echo esc_attr( $form_id ); ?>" class="get-timestamp" autocomplete="off">
		</div>
		*/
		?>
		<div class="col-12 form-group">
			<label><?php esc_html_e( 'Reminder before event', 'qrcdr' ); ?></label>
			<select class="form-select" name="eventreminder">
				<option value="">--</option>
				<option value="PT0M"><?php esc_html_e( 'When the event starts', 'qrcdr' ); ?></option>
				<option value="-PT5M">5 <?php esc_html_e( 'Minutes', 'qrcdr' ); ?></option>
				<option value="-PT10M">10 <?php esc_html_e( 'Minutes', 'qrcdr' ); ?></option>
				<option value="-PT15M">15 <?php esc_html_e( 'Minutes', 'qrcdr' ); ?></option>
				<option value="-PT30M">30 <?php esc_html_e( 'Minutes', 'qrcdr' ); ?></option>
				<option value="-PT1H">1 <?php esc_html_e( 'Hour', 'qrcdr' ); ?></option>
				<option value="-PT2H">2 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT3H">3 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT4H">4 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT5H">5 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT6H">6 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT12H">12 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT24H">24 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT48H">48 <?php esc_html_e( 'Hours', 'qrcdr' ); ?></option>
				<option value="-PT168H">1 <?php esc_html_e( 'Week', 'qrcdr' ); ?></option>
			</select>
		</div>
		<div class="col-12 form-group">
			<label for="eventlink-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Link', 'qrcdr' ); ?></label>
			<input type="text" name="eventlink" id="eventlink-<?php echo esc_attr( $form_id ); ?>" class="form-control" placeholder="http://" />
		</div>
		<div class="col-12 form-group">
			<label><?php esc_html_e( 'Notes', 'qrcdr' ); ?></label>
			<textarea rows="3" name="eventnote" class="form-control mb-2" maxlength="500"></textarea>
		</div>
	</div>
	</div>
</div>