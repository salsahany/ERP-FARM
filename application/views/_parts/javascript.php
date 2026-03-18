<!-- START SCRIPTS -->
        <!-- START PLUGINS -->
        <script type="text/javascript" src="<?php echo base_url('js/plugins/jquery/jquery.min.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/plugins/jquery/jquery-ui.min.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/plugins/bootstrap/bootstrap.min.js') ?>"></script>     
        <!-- END PLUGINS -->

        <!-- START ALL PAGE PLUGINS-->    
        <script type="text/javascript" src="<?php echo base_url('js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/plugins/icheck/icheck.min.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/plugins/scrolltotop/scrolltopcontrol.js') ?>"></script> 
        <!-- END ALL PAGE PLUGINS-->        
        
        <!-- START TEMPLATE -->
        <script type="text/javascript" src="<?php echo base_url('js/settings.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/plugins.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/actions.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/reinit.js') ?>"></script>
        <!-- END TEMPLATE -->

        <!-- LOADING OVERLAY CONTROL - Performance Optimization -->
        <script type="text/javascript">
        $(document).ready(function() {
            // Hide loading overlay when page is fully loaded
            $(window).on('load', function() {
                $('#loading-overlay').removeClass('active');
            });

            // Show loading overlay when form is submitted
            $('form').on('submit', function(e) {
                $('#loading-overlay').addClass('active');
            });

            // Hide loading overlay after AJAX completes
            $(document).ajaxStop(function() {
                $('#loading-overlay').removeClass('active');
            });

            // Show loading for specific links (optional)
            $('a.with-loading').on('click', function(e) {
                $('#loading-overlay').addClass('active');
            });
        });
        </script>
    <!-- END SCRIPTS -->