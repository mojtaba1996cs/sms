<?php
require_once('DBcon.php');
$db = new DBConnection;
$conn = $db->conn;
if(isset($_GET['id'])){
$student = $conn->query("SELECT * FROM students where id ='{$_GET['id']}'");
foreach($student->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>
<div class="container-fluid" dir='rtl'>
    <div id="msg"></div>
    <?php if(isset($_GET['id'])){?> <form action="" id="edit_student"><?php }else{?> <form action="" id="add_student"> <?php }?>	
        <input type="hidden" name="id" value="<?= isset($meta['id']) ? $meta['id'] : '' ?>">
        <div class="form-group">
            <label for="name">اسم الطالب</label> 
            <input type="text" name="username" id="name" class="form-control" value="<?php echo isset($meta['username']) ? $meta['username']: '' ?>" required>
        </div>
        <div class="form-group">
            <label for="age">العمر</label> 
            <input type="number" name="age" id="age"  class="form-control" value="<?php echo isset($meta['age']) ? $meta['age']: '' ?>" autocomplete="off" required>
        </div>
		<div class="form-group">
            <label for="class">الصف</label>
            <input type="text" name="class" id="class" class="form-control" value="<?php echo isset($meta['class']) ? $meta['class']: '' ?>" required  autocomplete="off">
        </div>
    </form>
</div>
<script>
var login= document.getElementById("submit");
var login2 = document.getElementById("submit2");
login2.style.display="none";
if(login2){
login.addEventListener('click',function(){
login.style.display="none";	
login2.style.display="block";
}
);
}
var login3= document.getElementById("submit3");
var login4 = document.getElementById("submit4");
login4.style.display="none";
if(login4){
login3.addEventListener('click',function(){
login3.style.display="none";	
login4.style.display="block";
}
);
}
 $('#add_student').submit(function (e) {
        e.preventDefault();
   var login = document.getElementById("submit");
   var login2 = document.getElementById("submit2");
        start_loader()
        $.ajax({
            url:'operations.php?f=save_student',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            dataType: 'json',
            error: err => {
                console.log(err)
                alert_toast("خطا في  الكود  ", "error");
                end_loader()
            },
            success: function (resp) {
                if (resp == 1) {
                    location.reload()
                }else if (resp == 3){
          $('#msg').html('<div class="alert alert-danger">يجب ملء كل الحقول</div>')
          login.style.display="block";
          login2.style.display="none";
					end_loader()
                } else {
                    $('#msg').html('<div class="alert alert-danger">اسم المستخدم موجود  </div>')
            login.style.display="block";
          login2.style.display="none";
                    end_loader()
                }
            }
        })
    })
 $('#edit_student').submit(function (e) {
        e.preventDefault();
   var login3 = document.getElementById("submit3");
   var login4 = document.getElementById("submit4");
        start_loader()
        $.ajax({
            url:'operations.php?f=edit_student',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            dataType: 'json',
            error: err => {
                console.log(err)
                alert_toast("خطا في  الكود  ", "error");
                end_loader()
            },
            success: function (resp) {
                if (resp == 1) {
                    location.reload()
                }else if (resp == 3){
          $('#msg').html('<div class="alert alert-danger">يجب ملء كل الحقول</div>')
          login3.style.display="block";
          login4.style.display="none";
					end_loader()
                }else{
                    $('#msg').html('<div class="alert alert-danger">اسم المستخدم موجود  </div>')
            login3.style.display="block";
          login4.style.display="none";
                    end_loader()
                }
            }
        })
    })
</script>