<script>
  $(document).ready(function(){
    window.uni_modal = function($title = '' , $url='',$size=""){
        start_loader()
        $.ajax({
            url:$url,
            error:err=>{
                console.log()
                alert("An error occured")
            },
            success:function(resp){
                if(resp){
                    $('#uni_modal .modal-title').html($title)
                    $('#uni_modal .modal-body').html(resp)
                    if($size != ''){
                        $('#uni_modal .modal-dialog').addClass($size+'  modal-dialog-centered')
                    }else{
                        $('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md modal-dialog-centered")
                    }
                    $('#uni_modal').modal({
                      show:true,
                      backdrop:'static',
                      keyboard:false,
                      focus:true
                    })
                    end_loader()
                }
            }
        })
    }
    window.uni_modal2 = function($title = '' , $url='',$size=""){
        start_loader()
        $.ajax({
            url:$url,
            error:err=>{
                console.log()
                alert("An error occured")
            },
            success:function(resp){
                if(resp){
                    $('#uni_modal2 .modal-title').html($title)
                    $('#uni_modal2 .modal-body').html(resp)
                    if($size != ''){
                        $('#uni_modal2 .modal-dialog').addClass($size+'  modal-dialog2-centered')
                    }else{
                        $('#uni_modal2 .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md modal-dialog2-centered")
                    }
                    $('#uni_modal2').modal({
                      show:true,
                      backdrop:'static',
                      keyboard:false,
                      focus:true
                    })
                    end_loader()
                }
            }
        })
    }
    window._conf = function($msg='',$func='',$params = []){
       $('#confirm_modal #confirm').attr('onclick',$func+"("+$params.join(',')+")")
       $('#confirm_modal .modal-body').html($msg)
       $('#confirm_modal').modal({
                      show:true,
                      backdrop:'static',
                      keyboard:false,
                      focus:true
                    })
    }
     $('#create_new').click(function(){
            uni_modal("<i class='fa fa-plus-square'></i> اضافة مستخدم جديد","add_student.php")
        })
                $('.edit_student').click(function(){
            uni_modal2("<i class='fa fa-edit'></i> تعديل بيانات الطالب","add_student.php?id="+$(this).attr('data-id'))
        })
        $('.delete_data').click(function(){
            _conf("هل أنت متأكد من حذف الطالب نهائيًا؟","delete_student",[$(this).attr('data-id')]); 
        })
		$('.table').dataTable({
			columnDefs: [
					{ orderable: false, targets: [4] }
			],
			order:[0,'asc']
		});
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
  })
  function delete_student($id){
		start_loader();
		$.ajax({
			url:"operations.php?f=delete_student",
			method:"POST",
			data:{id:$id},
			error:err=>{
				console.log(err)
				alert_toast("حدث خطأ.",'error');
				end_loader();
			},
			success:function(resp){
				if(resp == 1){
					location.reload();
               }else if (resp == 2){
					alert_toast("حدث .",'error');
					end_loader();
				}
			}
		})
	}
    
</script>
<script>
      $.widget.bridge('uibutton', $.ui.button)
    </script>
    <div id="script-list">
<script src="resources/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="resources/jquery-ui.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="resources/sweetalert2.min.js"></script>
    <!-- Toastr -->
    <script src="resources/toastr.min.js"></script>
    <script src="resources/script.js"></script>
    
    <!-- Bootstrap 4 -->
    <script src="resources/bootstrap.bundle.min.js"></script>
    <!-- Select2 -->
    <script src="resources/select2.full.min.js"></script>
    <!-- daterangepicker -->
    <script src="resources/moment.min.js"></script>
    <script src="resources/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="resources/tempusdominus-bootstrap-4.min.js"></script>
    <script src="resources/jquery.dataTables.min.js"></script>
    <script src="resources/dataTables.bootstrap4.min.js"></script>
    <script src="resources/dataTables.responsive.min.js"></script>
    <script src="resources/responsive.bootstrap4.min.js"></script>
    <script src="resources/adminlte.js"></script>
    </div>