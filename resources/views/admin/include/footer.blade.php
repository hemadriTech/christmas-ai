<!-- Main Footer -->
<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <footer class="main-footer text-center">
            <!-- Default to the left -->
            <strong>Copyright &copy; 2014 <a href="#">christmas ai</a>.</strong>
        </footer>
    </div>
</div>
</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<!-- datatable file do not remove -->
<!-- <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script> -->



<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="{{asset(config('global.g_siteurl_public') .'fAssets/js/custom.js')}}"></script>
<!-- <script src="{{asset(siteUrl().'fAssets/js/dropzone.js')}}"></script> -->
<script type="text/javascript">
    $('.main-list-table').removeClass('table-responsive');
    $('.sub-list-table').removeClass('table-responsive');
    /* msgSuccess msgError*/
    <?php if(Session::has('msgSuccess')){?>
         toastr.success(`Session::get('msgSuccess')}}`);
    <?php }elseif(Session::has('msgError')){?>
           toastr.error(`{{Session::get('msgError')}}`);
    <?php }?>
    
    $(document).on('click', '.pricing_type', function() {
        var data_id = $(this).attr('data-id');
        if (data_id == '1') {
            $('.pricing_manually').removeClass('hideDiv');
            $('.pricing_manually').addClass('showDiv');
            $('.pricing_auto').removeClass('showDiv');
            $('.pricing_auto').addClass('hideDiv');
        } else if (data_id == '2') {
            $('.pricing_manually').removeClass('showDiv');
            $('.pricing_manually').addClass('hideDiv');
            $('.pricing_auto').removeClass('hideDiv');
            $('.pricing_auto').addClass('showDiv');
        }
    });
    /* Owner_check_box_script_start */
    function updateMainCheckboxState() {
            /*Check if all sub-checkboxes are checked*/
            var allSubChecked = $('.v_owner_id').length === $('.v_owner_id:checked').length;
            /*Update the state of the main checkbox*/
            $('#v_comapany_id').prop('checked', allSubChecked);
    } 


    function toggleTab(e) {
        var hrefVal = $(e).attr('href');
        $('.nav-tabs li').removeClass('active');
        $('.nav-tabs li[data-active="' + hrefVal + '"]').addClass('active');
    }
</script>



<script>

</script>

<!-- datatable for payment list -->


</body>

</html>