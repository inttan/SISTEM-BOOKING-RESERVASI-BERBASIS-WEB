<footer class="main-footer">
   <div class="pull-right hidden-xs">
       <b>Version</b> 1.0.0 | Page rendered in <strong>{elapsed_time}</strong> seconds.
   </div>
   <strong>Copyright &copy; 2020 - <?= date('Y') ?> <a href="https://shopee.co.id/muhaidi7499" target="blank">Oscar Store</a>.</strong> All rights reserved.
</footer>


 <!-- Control Sidebar -->
 <aside class="control-sidebar control-sidebar-dark">
   <!-- Create the tabs -->
   <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
     <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
     <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
   </ul>
   <!-- Tab panes -->
   <div class="tab-content">
     <!-- Home tab content -->
     <div class="tab-pane" id="control-sidebar-home-tab">
       <h3 class="control-sidebar-heading">Recent Activity</h3>
       <ul class="control-sidebar-menu">
         <li>
           <a href="javascript:void(0)">
             <i class="menu-icon fa fa-birthday-cake bg-red"></i>


             <div class="menu-info">
               <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>


               <p>Will be 23 on April 24th</p>
             </div>
           </a>
         </li>
         <li>
           <a href="javascript:void(0)">
             <i class="menu-icon fa fa-user bg-yellow"></i>


             <div class="menu-info">
       <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>


               <p>New phone +1(800)555-1234</p>
             </div>
           </a>
         </li>
         <li>
           <a href="javascript:void(0)">
             <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>


             <div class="menu-info">
        <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>


               <p>nora@example.com</p>
             </div>
           </a>
         </li>
         <li>
           <a href="javascript:void(0)">
             <i class="menu-icon fa fa-file-code-o bg-green"></i>


             <div class="menu-info">
         <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>


               <p>Execution time 5 seconds</p>
             </div>
           </a>
         </li>
       </ul>
       <!-- /.control-sidebar-menu -->


       <h3 class="control-sidebar-heading">Tasks Progress</h3>
       <ul class="control-sidebar-menu">
         <li>
           <a href="javascript:void(0)">
             <h4 class="control-sidebar-subheading">
               Custom Template Design
               <span class="label label-danger pull-right">70%</span>
             </h4>


             <div class="progress progress-xxs">
     <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
             </div>
           </a>
         </li>
         <li>
           <a href="javascript:void(0)">
             <h4 class="control-sidebar-subheading">
               Update Resume
               <span class="label label-success pull-right">95%</span>
             </h4>


             <div class="progress progress-xxs">
    <div class="progress-bar progress-bar-success" style="width: 95%"></div>
             </div>
           </a>
         </li>
         <li>
           <a href="javascript:void(0)">
             <h4 class="control-sidebar-subheading">
               Laravel Integration
               <span class="label label-warning pull-right">50%</span>
             </h4>


             <div class="progress progress-xxs">
     <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
             </div>
           </a>
         </li>
         <li>
           <a href="javascript:void(0)">
             <h4 class="control-sidebar-subheading">
               Back End Framework
               <span class="label label-primary pull-right">68%</span>
             </h4>


             <div class="progress progress-xxs">
    <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
             </div>
           </a>
         </li>
       </ul>
       <!-- /.control-sidebar-menu -->


     </div>
     <!-- /.tab-pane -->
     <!-- Stats tab content -->
     <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
     <!-- /.tab-pane -->
     <!-- Settings tab content -->
     <div class="tab-pane" id="control-sidebar-settings-tab">
       <form method="post">
         <h3 class="control-sidebar-heading">General Settings</h3>


         <div class="form-group">
           <label class="control-sidebar-subheading">
             Report panel usage
             <input type="checkbox" class="pull-right" checked>
           </label>


           <p>
             Some information about this general settings option
           </p>
         </div>
         <!-- /.form-group -->


         <div class="form-group">
           <label class="control-sidebar-subheading">
             Allow mail redirect
             <input type="checkbox" class="pull-right" checked>
           </label>


           <p>
             Other sets of options are available
           </p>
         </div>
         <!-- /.form-group -->


         <div class="form-group">
           <label class="control-sidebar-subheading">
             Expose author name in posts
             <input type="checkbox" class="pull-right" checked>
           </label>


           <p>
             Allow the user to show his name in blog posts
           </p>
         </div>
         <!-- /.form-group -->


         <h3 class="control-sidebar-heading">Chat Settings</h3>


         <div class="form-group">
           <label class="control-sidebar-subheading">
             Show me as online
             <input type="checkbox" class="pull-right" checked>
           </label>
         </div>
         <!-- /.form-group -->


         <div class="form-group">
           <label class="control-sidebar-subheading">
             Turn off notifications
             <input type="checkbox" class="pull-right">
           </label>
         </div>
         <!-- /.form-group -->


         <div class="form-group">
           <label class="control-sidebar-subheading">
             Delete chat history
             <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
           </label>
         </div>
         <!-- /.form-group -->
       </form>
     </div>
     <!-- /.tab-pane -->
   </div>
 </aside>
 <!-- /.control-sidebar -->
 <!-- Add the sidebar's background. This div must be placed
      immediately after the control sidebar -->
 <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->


<!-- Sweet Alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets') ?>/bower_components/izitoast/iziToast.min.js"></script>
<!-- jQuery 3 -->
<script src="<?= base_url('assets') ?>/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?= base_url('assets') ?>/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="<?= base_url('assets') ?>/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?= base_url('assets') ?>/bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('assets') ?>/dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?= base_url('assets') ?>/dist/js/demo.js"></script>
<!-- PACE -->
<script src="<?= base_url('assets') ?>/bower_components/pace/pace.min.js"></script>
<!-- Select2 -->
<script src="<?= base_url('assets') ?>/bower_components/select2/dist/js/select2.full.min.js"></script>
<!-- Data Table -->
<script src="<?= base_url('assets') ?>/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets') ?>/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?= base_url('assets') ?>/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- CK Editor -->
<script src="<?= base_url('assets') ?>/bower_components/ckeditor/ckeditor.js"></script>
<!-- FLOT CHARTS -->
<script src="<?= base_url('assets') ?>/bower_components/Flot/jquery.flot.js"></script>
<!-- FLOT RESIZE PLUGIN - allows the chart to redraw when the window is resized -->
<script src="<?= base_url('assets') ?>/bower_components/Flot/jquery.flot.resize.js"></script>
<!-- FLOT PIE PLUGIN - also used to draw donut charts -->
<script src="<?= base_url('assets') ?>/bower_components/Flot/jquery.flot.pie.js"></script>
<!-- FLOT CATEGORIES PLUGIN - Used to draw bar charts -->
<script src="<?= base_url('assets') ?>/bower_components/Flot/jquery.flot.categories.js"></script>
<script>
   $(document).ready(function() {
       setInterval(function() {
         var start_time = new Date("<?php echo $this->session->userdata('start_time'); ?>");
         var now = new Date();
         var time_diff = now - start_time;
         var seconds = Math.floor(time_diff / 1000);
         var minutes = Math.floor(seconds / 60);
         var hours = Math.floor(minutes / 60);
         minutes = minutes % 60;
         seconds = seconds % 60;
         var session_time = hours + " Jam " + minutes + " Menit " + seconds + " Detik";
         var timezone = new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }).split(' ')[2];
         $("#session_time").html(session_time + " " + timezone);
       }, 1000);
   });
</script>
<script>
 $(document).ready(function() {
   setInterval(function() {
     var date = new Date();
     var options = { timeZone: "Asia/Jakarta", hour12: false };
     var time = date.toLocaleTimeString("en-US", options);
     var day = date.toLocaleDateString("id-ID", { weekday: "long" });
     var date = date.toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" });
     $("#clock").html(day + ", " + date + " " + time);
   }, 1000);
 });
</script>
<script>
 //Konfirmasi
 $('.tombol-yakin').on('click', function (e) {
  e.preventDefault();
  const href = $(this).attr('href');
  const isiData = $(this).data('isidata');

  Swal.fire({
    title: 'Apakah anda yakin?',
    text: isiData,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ya, Logout!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = href;
    }
  });
});



 // Data Table
 $(document).ready( function () {
   $('#dataTable').DataTable();
 } );


 // Data Table
 $(document).ready( function () {
   $('.dataTable').DataTable();
 } );
  // Notifikasi Success
 const flashData = $('.flash-data').data('flashdata');
 if (flashData){
   // swal({
   //   title: "Selamat!",
   //   text: flashData,
   //   icon: "success",
   // });
   iziToast.success({
     title: 'Selamat!',
     message: flashData,
     position: 'topRight',
   });
 }


 // Notifikasi Error
 const flashDaraError = $('.flash-data-error').data('flashdataerror');
 if (flashDaraError){
   // swal({
   //   title: "Maaf!",
   //   text: flashDaraError,
   //   icon: "error",
   // });
   iziToast.error({
     title: 'Maaf!',
     message: flashDaraError,
     position: 'topRight',
   });
 }


 // Efek Loading
 $(document).ajaxStart(function () {
   Pace.restart()
 })


 $(function () {
   //Initialize Select2 Elements
   $('.select2').select2()
 })


 //Editor
 $(function () {
   // Replace the <textarea id="editor1"> with a CKEditor
   // instance, using default configuration.
   CKEDITOR.replace('editor1')
   //bootstrap WYSIHTML5 - text editor
   $('.textarea').wysihtml5()
 })
   // Sow Password
 $(document).ready(function() {
   $('#checkbox').click(function() {
     if($(this).is(':checked')){
       $('#password').attr('type','text');
     } else {
       $('#password').attr('type','password');
     }
   });
 });
</script>
<script>
 $(function () {
   /*
    * Flot Interactive Chart
    * -----------------------
    */
   // We use an inline data source in the example, usually data would
   // be fetched from a server
   var data = [], totalPoints = 100


   function getRandomData() {


     if (data.length > 0)
       data = data.slice(1)


     // Do a random walk
     while (data.length < totalPoints) {


       var prev = data.length > 0 ? data[data.length - 1] : 50,
           y    = prev + Math.random() * 10 - 5


       if (y < 0) {
         y = 0
       } else if (y > 100) {
         y = 100
       }


       data.push(y)
     }


     // Zip the generated y values with the x values
     var res = []
     for (var i = 0; i < data.length; ++i) {
       res.push([i, data[i]])
     }


     return res
   }


   var interactive_plot = $.plot('#interactive', [getRandomData()], {
     grid  : {
       borderColor: '#f3f3f3',
       borderWidth: 1,
       tickColor  : '#f3f3f3'
     },
     series: {
       shadowSize: 0, // Drawing is faster without shadows
       color     : '#3c8dbc'
     },
     lines : {
       fill : true, //Converts the line chart to area chart
       color: '#3c8dbc'
     },
     yaxis : {
       min : 0,
       max : 100,
       show: true
     },
     xaxis : {
       show: true
     }
   })


   var updateInterval = 500 //Fetch data ever x milliseconds
   var realtime       = 'on' //If == to on then fetch data every x seconds. else stop fetching
   function update() {


     interactive_plot.setData([getRandomData()])


     // Since the axes don't change, we don't need to call plot.setupGrid()
     interactive_plot.draw()
     if (realtime === 'on')
       setTimeout(update, updateInterval)
   }


   //INITIALIZE REALTIME DATA FETCHING
   if (realtime === 'on') {
     update()
   }
   //REALTIME TOGGLE
   $('#realtime .btn').click(function () {
     if ($(this).data('toggle') === 'on') {
       realtime = 'on'
     }
     else {
       realtime = 'off'
     }
     update()
   })
   /*
    * END INTERACTIVE CHART
    */


   /*
    * LINE CHART
    * ----------
    */
   //LINE randomly generated data


   var sin = [], cos = []
   for (var i = 0; i < 14; i += 0.5) {
     sin.push([i, Math.sin(i)])
     cos.push([i, Math.cos(i)])
   }
   var line_data1 = {
     data : sin,
     color: '#3c8dbc'
   }
   var line_data2 = {
     data : cos,
     color: '#00c0ef'
   }
   $.plot('#line-chart', [line_data1, line_data2], {
     grid  : {
       hoverable  : true,
       borderColor: '#f3f3f3',
       borderWidth: 1,
       tickColor  : '#f3f3f3'
     },
     series: {
       shadowSize: 0,
       lines     : {
         show: true
       },
       points    : {
         show: true
       }
     },
     lines : {
       fill : false,
       color: ['#3c8dbc', '#f56954']
     },
     yaxis : {
       show: true
     },
     xaxis : {
       show: true
     }
   })
   //Initialize tooltip on hover
   $('<div class="tooltip-inner" id="line-chart-tooltip"></div>').css({
     position: 'absolute',
     display : 'none',
     opacity : 0.8
   }).appendTo('body')
   $('#line-chart').bind('plothover', function (event, pos, item) {


     if (item) {
       var x = item.datapoint[0].toFixed(2),
           y = item.datapoint[1].toFixed(2)


   $('#line-chart-tooltip').html(item.series.label + ' of ' + x + ' = ' + y)
         .css({ top: item.pageY + 5, left: item.pageX + 5 })
         .fadeIn(200)
     } else {
       $('#line-chart-tooltip').hide()
     }


   })
   /* END LINE CHART */


   /*
    * FULL WIDTH STATIC AREA CHART
    * -----------------
    */
   var areaData = [[2, 88.0], [3, 93.3], [4, 102.0], [5, 108.5], [6, 115.7], [7, 115.6],
     [8, 124.6], [9, 130.3], [10, 134.3], [11, 141.4], [12, 146.5], [13, 151.7], [14, 159.9],
     [15, 165.4], [16, 167.8], [17, 168.7], [18, 169.5], [19, 168.0]]
   $.plot('#area-chart', [areaData], {
     grid  : {
       borderWidth: 0
     },
     series: {
       shadowSize: 0, // Drawing is faster without shadows
       color     : '#00c0ef'
     },
     lines : {
       fill: true //Converts the line chart to area chart
     },
     yaxis : {
       show: false
     },
     xaxis : {
       show: false
     }
   })


   /* END AREA CHART */


   /*
    * BAR CHART
    * ---------
    */


   var bar_data = {
     data : [
     ['Januari', <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "01" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Februari',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "02" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Maret',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "03" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['April',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "04" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Mei',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "05" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Juni',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "06" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Juli',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "07" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Augustus',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "08" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['September',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "09" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Oktober',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "10" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['November',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "11" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>],
     ['Desember',  <?php echo $this->db->query('SELECT id FROM tb_booking WHERE MONTH(tanggal) = "12" AND YEAR(tanggal) = "'.date('Y').'" ')->num_rows() ?>]],
     color: '#3c8dbc'
   }
   $.plot('#bar-chart', [bar_data], {
     grid  : {
       borderWidth: 1,
       borderColor: '#f3f3f3',
       tickColor  : '#f3f3f3'
     },
     series: {
       bars: {
         show    : true,
         barWidth: 0.5,
         align   : 'center'
       }
     },
     xaxis : {
       mode      : 'categories',
       tickLength: 0
     }
   })
 })


 /*
  * Custom Label formatter
  * ----------------------
  */
 function labelFormatter(label, series) {
   return '<div style="font-size:13px; text-align:center; padding:2px; color: #fff; font-weight: 600;">'
     + label
     + '<br>'
     + Math.round(series.percent) + '%</div>'
 }
</script>
</body>
</html>

