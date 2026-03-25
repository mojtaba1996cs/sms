<body>
<?php require_once('DBcon.php')?>
<?php require_once('header.php')?>
<?php require_once('operations.php')?>
<?php if(isset($_SESSION['msg'])): ?>
<script>
	alert_toast("<?php  echo $_SESSION['msg']?>",'success')
</script>
<?php unset($_SESSION['msg']); endif;?>
<nav class="navbar  navbar-light shadow">
<div class="header-content">
<h2>🎓 نظام إدارة الطلاب</h2>
</div> 
</nav>
<br>
<div class="container-fluid">
<div class="col-lg-12">
</div>
<div class="card card-outline rounded-0 card-primary">
	<div class="card-header">
		<h3 class="card-title">قائمة الطلاب</h3>
		<div class="card-tools">
			<a class="btn btn-sm btn-flat btn-primary" id="create_new" ><i class="fa fa-plus"></i> اضافة مستخدم جديد</a>
		</div>
	</div>
	<div class="card-body">
		<div class="container-fluid">
        <?php 
		$db = new DBConnection;
              $conn = $db->conn;
					$i = 1;
				$qry = $conn->query("SELECT *  FROM `students` order by id DESC");
			if($qry->num_rows > 0):
					?>
			<table class="table table-hover table-striped table-bordered" dir='rtl'>
				<colgroup>
					<col width="5%">
					<col width="20%">
					<col width="20%">
					<col width="20%">
					<col width="10%">
				</colgroup>
				<thead>
					<tr>
						<th>#</th>
						<th>اسم الطلاب</th>
						<th>العمر </th>
						<th>الصف</th>
						<th>اجراء</th>
					</tr>
				</thead>
				<tbody>
					<?php while($row = $qry->fetch_assoc()) : 
						$id = $row['id'];
						?>
						
						<tr>
							<td class="text-center"><?php echo $i++; ?></td>
							<td><p class="m-0 truncate-1"><?= $row['username'] ?></p></td>
							<td><p class="m-0 truncate-1"><?= $row['age'] ?></p></td>
							<td><p class="m-0 truncate-1"><?= $row['class'] ?></p></td>
							<td align="center">
<button type="button" class="btn btn-flat p-1 btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    تحرير
<span class="sr-only"></span></button>
<div class="dropdown-menu" role="menu">
<a class="dropdown-item edit_student" href="javascript:void(0)"  data-id="<?php echo $row['id'] ?>"><span class="fa fa-edit"></span>تعديل</a>
<div class="dropdown-divider"></div>
<a class="dropdown-item delete_data" href="javascript:void(0)"  data-id="<?php echo $row['id'] ?>"><span class="fa fa-trash text-danger"></span>حذف </a>
</div>
</td></tr>
<?php endwhile; ?>
		    </tbody>
			</table>
			<?php
else :
    echo "<h4 class='text-center'>لا توجد بيانات</h4>";
endif;
?>

		</div>
		</div>
	</div>
    </div>
 <div class="modal fade" id="uni_modal" role='dialog'>
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
      <div class="modal-content rounded-0">
        <div class="modal-header" dir='rtl'>
        <h5 class="modal-title"></h5>
      </div>
      <div class="modal-body">
      </div>
      <div class="modal-footer">
         <button type="button" class="btn btn-sm btn-flat btn-primary" id="submit" onclick="$('#uni_modal form').submit()">حفظ</button>
         <button type="button" id="submit2" style='display:none;' class="btn btn-sm btn-flat btn-primary">جاري الحفظ</button>
        <button type="button" class="btn btn-sm btn-flat btn-secondary" data-dismiss="modal">اغلاق</button>	
        
      </div>
      </div>
    </div>
    </div> 
     <div class="modal fade" id="confirm_modal" role='dialog'>
    <div class="modal-dialog modal-md modal-dialog3-centered" role="document">
      <div class="modal-content rounded-0">
        <div class="modal-header" dir='rtl'>
        <h5 class="modal-title">تاكـيد</h5>
      </div>
      <div class="modal-body" dir='rtl'>
        <div id="delete_content"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-flat btn-primary" id='confirm' onclick="">تاكـيد</button>
        <button type="button" class="btn btn-sm btn-flat btn-secondary" data-dismiss="modal">الغاء</button>
      </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="uni_modal2" role='dialog'>
    <div class="modal-dialog modal-md modal-dialog2-centered" role="document">
      <div class="modal-content rounded-0">
        <div class="modal-header" dir='rtl'>
        <h5 class="modal-title" ></h5>
      </div>
      <div class="modal-body">
      </div>
      <div class="modal-footer">
         <button type="button" class="btn btn-sm btn-flat btn-primary" id="submit3" onclick="$('#uni_modal2 form').submit()">تعديل</button>
         <button type="button" id="submit4" style='display:none;' class="btn btn-sm btn-flat btn-primary">جاري التعديل</button>
        <button type="button" class="btn btn-sm btn-flat btn-secondary" data-dismiss="modal">اغلاق</button>	
      </div>
      </div>
    </div>
  </div>
<?php require_once('footer.php')?>

</body>