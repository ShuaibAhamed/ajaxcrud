<!DOCTYPE html>
<html>
<head>
<title>Laravel AJAX CRUD</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>User Form</h2>
<form id="userForm">
@csrf
<label>Name</label>
<input type="text" id="name"><br><br>
<label>Email</label>
<input type="email" id="email"><br><br>
<label>Age</label>
<input type="number" id="age"><br><br>
<label>Qualification</label>
<select id="qualification_id">
    <option value="">Select Qualification</option>
    @foreach($qualifications as $q)
    <option value="{{ $q->id }}">{{ $q->name }}</option>
    @endforeach
</select>
<br><br>
<label>Address</label>
<textarea id="address"></textarea>
<br><br>

<h3>Hobbies</h3>
<div id="hobbyArea">
<input type="text" class="hobby">
</div>
<br>
<button type="button" id="addHobby">Add Hobby</button>
<br><br>
<button type="submit" id="submitBtn">Save</button>
<button type="button" id="cancelBtn" style="display:none;">Cancel</button>
<input type="hidden" id="userId">
</form>

<hr>
<h2>User Table</h2>
<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Qualification</th>
            <th>Hobbies</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="userTable"></tbody>
</table>

<script>
$(document).ready(function(){
    loadUsers();

    function loadUsers(){
        $.get('/users/list',function(data){
            let rows='';
            data.forEach(user=>{
                let hobbies = user.hobbies.map(h=>h.name).join(',');
                rows+=`
                <tr>
                    <td>${user.id}</td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>${user.qualification ? user.qualification.name : ''}</td>
                    <td>${hobbies}</td>
                    <td>
                        <button onclick="editUser(${user.id})">Edit</button>
                        <button onclick="deleteUser(${user.id})">Delete</button>
                    </td>
                </tr>
                `;
            });
            $('#userTable').html(rows);
        });
    }

    $('#addHobby').click(function(){
        $('#hobbyArea').append('<input type="text" class="hobby"><br>');
    });

    $('#userForm').submit(function(e){
        e.preventDefault();
        let hobbies=[];
        $('.hobby').each(function(){
            if($(this).val()!=''){
                hobbies.push($(this).val());
            }
        });

        let userId = $('#userId').val();
        let url = userId ? '/users/update/'+userId : '/users/store';

        $.ajax({
            url:url,
            type:'POST',
            data:{
                name:$('#name').val(),
                email:$('#email').val(),
                age:$('#age').val(),
                qualification_id:$('#qualification_id').val(),
                address:$('#address').val(),
                hobbies:hobbies,
                _token:$('input[name=_token]').val()
            },
            success:function(){
                $('#userForm')[0].reset();
                $('#userId').val('');
                $('#submitBtn').text('Save');
                $('#cancelBtn').hide();
                loadUsers();
            }
        });
    });

    $('#cancelBtn').click(function(){
        $('#userForm')[0].reset();
        $('#userId').val('');
        $('#submitBtn').text('Save');
        $(this).hide();
    });
});

function editUser(id){
    $.get('/users/edit/'+id,function(user){
        $('#name').val(user.name);
        $('#email').val(user.email);
        $('#age').val(user.age);
        $('#qualification_id').val(user.qualification_id);
        $('#address').val(user.address);
        $('#userId').val(user.id);
        $('#submitBtn').text('Update');
        $('#cancelBtn').show();
        $('#hobbyArea').html('');

        if(user.hobbies.length>0){
            user.hobbies.forEach(h=>{
                $('#hobbyArea').append('<input type="text" class="hobby" value="'+h.name+'"><br>');
            });
        }else{
            $('#hobbyArea').append('<input type="text" class="hobby">');
        }
    });
}

function deleteUser(id){
    $.ajax({
        url:'/users/delete/'+id,
        type:'DELETE',
        data:{_token:$('input[name=_token]').val()},
        success:function(){
            location.reload();
        }
    });
}
</script>

</body>
</html>
