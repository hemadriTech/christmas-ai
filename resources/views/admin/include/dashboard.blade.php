
@include('admin.include.header')
<style>
    .msgSuccess, .msgError {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 5px;
    margin-bottom: 10px;
    font-weight: bold;
    text-align: center;
    float: right;
    font-size: 14px;
}

/* Success message styling */
.msgSuccess {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Error message styling */
.msgError {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

</style>
<link rel="stylesheet" type="text/css" href="{{asset(config('global.g_siteurl_public') .'/fAssets/css/customeStyle.css')}}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-main-wrapp">
        <section class="content-header">            
            <div class="row d-flex  align-items-center h-100">
                <div class="col-10"></div>
                <div class="col-2">
                    @if(session()->exists('msgSuccess')) 
                        <span class="msgSuccess p-2" id="msgSuccess" style="float: right;">
                                {{ session()->get("msgSuccess") }} {{session()->forget('msgSuccess')}} 
                        </span>
                    @endif
                    @if(session()->exists('msgError'))
                        <span class="msgError p-2" id='msgError' style="float: right;">
                            {{ session()->get("msgError") }} {{session()->forget('msgError')}} 
                        </span>
                    @endif
                </div>
            </div>
            <div class="Vehical-card-main">
                <div class="vehical-innar">
                    <div class="vehical-display-set">
                        <h2>@yield('title')</h2>
                        @section('add_button') @show
                    </div>
                </div>
                <div class="main-list-table table-responsive">
                    @section('container') @show        
                </div>
            </div>            
        </section>
    </div>
    <!-- /.content -->
</div>

<!-- footer content start -->    
@include('admin.include.footer')
<!-- footer content start -->    

       