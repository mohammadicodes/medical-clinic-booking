<div class="mcb-booking-container">
    <h2><?php _e('Book an Appointment', 'medical-clinic-booking'); ?></h2>
    
    <form id="mcb-booking-form" method="post">
        <div class="mcb-form-step" data-step="1">
            <h3><?php _e('Select Service', 'medical-clinic-booking'); ?></h3>
            
            <div class="mcb-form-group">
                <label for="mcb-service"><?php _e('Service', 'medical-clinic-booking'); ?></label>
                <select id="mcb-service" name="service" required>
                    <option value=""><?php _e('Select a service', 'medical-clinic-booking'); ?></option>
                    <?php 
                    global $wpdb;
                    $services = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}mcb_services");
                    foreach ($services as $service) : ?>
                        <option value="<?php echo $service->id; ?>">
                            <?php echo $service->name; ?> (<?php echo $service->duration; ?> min)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="button" class="mcb-next-btn"><?php _e('Next', 'medical-clinic-booking'); ?></button>
        </div>
        
        <div class="mcb-form-step" data-step="2" style="display:none;">
            <h3><?php _e('Select Doctor', 'medical-clinic-booking'); ?></h3>
            
            <div class="mcb-form-group">
                <label for="mcb-doctor"><?php _e('Doctor', 'medical-clinic-booking'); ?></label>
                <select id="mcb-doctor" name="doctor" required>
                    <option value=""><?php _e('Select a doctor', 'medical-clinic-booking'); ?></option>
                    <?php 
                    $doctors = get_users(['role' => 'doctor']);
                    foreach ($doctors as $doctor) : ?>
                        <option value="<?php echo $doctor->ID; ?>">
                            <?php echo $doctor->display_name; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="button" class="mcb-prev-btn"><?php _e('Previous', 'medical-clinic-booking'); ?></button>
            <button type="button" class="mcb-next-btn"><?php _e('Next', 'medical-clinic-booking'); ?></button>
        </div>
        
        <div class="mcb-form-step" data-step="3" style="display:none;">
            <h3><?php _e('Select Date & Time', 'medical-clinic-booking'); ?></h3>
            
            <div class="mcb-form-group">
                <label for="mcb-date"><?php _e('Date', 'medical-clinic-booking'); ?></label>
                <input type="text" id="mcb-date" name="date" class="mcb-datepicker" required>
            </div>
            
            <div class="mcb-form-group">
                <label><?php _e('Available Time Slots', 'medical-clinic-booking'); ?></label>
                <div id="mcb-time-slots" class="mcb-time-slots">
                    <?php _e('Please select a date first', 'medical-clinic-booking'); ?>
                </div>
            </div>
            
            <button type="button" class="mcb-prev-btn"><?php _e('Previous', 'medical-clinic-booking'); ?></button>
            <button type="button" class="mcb-next-btn"><?php _e('Next', 'medical-clinic-booking'); ?></button>
        </div>
        
        <div class="mcb-form-step" data-step="4" style="display:none;">
            <h3><?php _e('Your Information', 'medical-clinic-booking'); ?></h3>
            
            <div class="mcb-form-group">
                <label for="mcb-name"><?php _e('Full Name', 'medical-clinic-booking'); ?></label>
                <input type="text" id="mcb-name" name="name" required>
            </div>
            
            <div class="mcb-form-group">
                <label for="mcb-email"><?php _e('Email', 'medical-clinic-booking'); ?></label>
                <input type="email" id="mcb-email" name="email" required>
            </div>
            
            <div class="mcb-form-group">
                <label for="mcb-phone"><?php _e('Phone Number', 'medical-clinic-booking'); ?></label>
                <input type="tel" id="mcb-phone" name="phone" required>
            </div>
            
            <div class="mcb-form-group">
                <label for="mcb-notes"><?php _e('Notes (Optional)', 'medical-clinic-booking'); ?></label>
                <textarea id="mcb-notes" name="notes"></textarea>
            </div>
            
            <input type="hidden" id="mcb-start-time" name="start_time">
            <input type="hidden" id="mcb-end-time" name="end_time">
            
            <button type="button" class="mcb-prev-btn"><?php _e('Previous', 'medical-clinic-booking'); ?></button>
            <button type="submit" class="mcb-submit-btn"><?php _e('Book Appointment', 'medical-clinic-booking'); ?></button>
        </div>
    </form>
    
    <div id="mcb-booking-response" style="display:none;"></div>
</div>