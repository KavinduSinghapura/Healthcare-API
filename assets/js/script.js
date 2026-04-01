function SaveDriver() {

    var name = document.getElementById("name").value;
    var phone = document.getElementById("phone").value;
    var password = document.getElementById("password").value;
    var location = document.getElementById("districtSelector2").value;

    if (name == "") {
        document.getElementById("toast-body").innerHTML = "Please Enter Driver's Name";
        document.getElementById("toast-body").className = "toast-body text-white";
        var ToastElement = document.getElementById("myToast");
        var toast = new bootstrap.Toast(ToastElement);
        ToastElement.className = "toast bg-danger"
        toast.show();
    } else if (phone == "") {
        document.getElementById("toast-body").innerHTML = "Please Enter Driver's Mobile Number";
        document.getElementById("toast-body").className = "toast-body text-white";
        var ToastElement = document.getElementById("myToast");
        var toast = new bootstrap.Toast(ToastElement);
        ToastElement.className = "toast bg-danger"
        toast.show();
    } else if (password == "") {
        document.getElementById("toast-body").innerHTML = "Please Enter Driver's Password";
        document.getElementById("toast-body").className = "toast-body text-white";
        var ToastElement = document.getElementById("myToast");
        var toast = new bootstrap.Toast(ToastElement);
        ToastElement.className = "toast bg-danger"
        toast.show();
    } else if (location == 0) {
        document.getElementById("toast-body").innerHTML = "Please Select Location";
        document.getElementById("toast-body").className = "toast-body text-white";
        var ToastElement = document.getElementById("myToast");
        var toast = new bootstrap.Toast(ToastElement);
        ToastElement.className = "toast bg-danger"
        toast.show();
    } else {

        var form = new FormData();
        form.append("n", name);
        form.append("ph", phone);
        form.append("pw", password);
        form.append("l", location);

        var request = new XMLHttpRequest();

        request.open("POST", "driverRegistrationProcess.php", true);
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;

                if (response == "success") {

                    document.getElementById("toast-body").innerHTML = "Successfuly Registered";
                    document.getElementById("toast-body").className = "toast-body text-white";
                    var ToastElement = document.getElementById("myToast");
                    var toast = new bootstrap.Toast(ToastElement);
                    ToastElement.className = "toast bg-success"
                    toast.show();


                    setInterval(function () {
                        window.location.reload();
                    }, 1500);
                } else {
                    document.getElementById("toast-body").innerHTML = response;
                    document.getElementById("toast-body").className = "toast-body text-white";
                    var ToastElement = document.getElementById("myToast");
                    var toast = new bootstrap.Toast(ToastElement);
                    ToastElement.className = "toast bg-danger"
                    toast.show();
                }

            }
        }
        request.send(form);

    }

}

function SaveAmbulance() {

    var vno = document.getElementById("v-no").value;
    var location = document.getElementById("districtSelector1").value;

    var form = new FormData();

    form.append("v", vno);
    form.append("l", location);

    var request = new XMLHttpRequest();
    request.open("POST", "ambulanceRegistrationProcess.php", true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {

                document.getElementById("toast-body").innerHTML = "Successfuly Registered";
                document.getElementById("toast-body").className = "toast-body text-white";
                var ToastElement = document.getElementById("myToast");
                var toast = new bootstrap.Toast(ToastElement);
                ToastElement.className = "toast bg-success"
                toast.show();


                setInterval(function () {
                    window.location.reload();
                }, 1500);
            } else {
                document.getElementById("toast-body").innerHTML = response;
                document.getElementById("toast-body").className = "toast-body text-white";
                var ToastElement = document.getElementById("myToast");
                var toast = new bootstrap.Toast(ToastElement);
                ToastElement.className = "toast bg-danger"
                toast.show();
            }
        }
    }
    request.send(form);

}

function loadAmbulanceData(page) {

    var request = new XMLHttpRequest();
    request.open("GET", "loadAmbulanceDataProcess.php?page=" + page, true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);
            let html = "";
            data.ambulances.forEach(function (a) {
                html += `
<tr>
<td>${a.id}</td>
<td>${a.v_number}</td>
<td class="d-none"> <button class="btn btn-sm btn-danger">Delete</button></td>
</tr>
`;
            });
            document.getElementById("tableData").innerHTML = html;
            renderAmbulancePagination(data.totalPages, data.currentPage);
        }
    }
    request.send();

}

function renderAmbulancePagination(totalPages, currentPage) {

    var html = "";

    if (currentPage > 1) {
        html += `<li class="page-item">
<a class="page-link" onclick="loadAmbulanceData(${currentPage - 1})">&laquo;</a>
</li>`;
    }

    var start = Math.max(1, currentPage - 1);
    var end = Math.min(totalPages, start + 2);

    for (let i = start; i <= end; i++) {
        html += `<li class="page-item ${i == currentPage ? 'active' : ''}">
<a class="page-link" onclick="loadAmbulanceData(${i})">${i}</a>
</li>`;
    }

    if (currentPage < totalPages) {

        html += `<li class="page-item">
<a class="page-link" onclick="loadAmbulanceData(${currentPage + 1})">&raquo;</a>
</li>`;


    }

    document.getElementById("pagination1").innerHTML = html;

}


function loadDriverData(page) {

    var request = new XMLHttpRequest();
    request.open("GET", "loadDriverDataProcess.php?page=" + page, true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);
            let html = "";
            data.drivers.forEach(function (d) {
                html += `
 <tr>
            <td>${d.id}</td>
            <td>${d.name}</td>
            <td>${d.phone}</td>
            <td class="d-none"> <button class="btn btn-sm btn-danger">Delete</button></td>

        </tr>
`;
            });
            document.getElementById("tableData1").innerHTML = html;
            renderDriverPagination(data.totalPages, data.currentPage);
        }
    }
    request.send();

}

function renderDriverPagination(totalPages, currentPage) {

    var html = "";

    if (currentPage > 1) {
        html += `<li class="page-item">
<a class="page-link" onclick="loadDriverData(${currentPage - 1})">&laquo;</a>
</li>`;
    }

    var start = Math.max(1, currentPage - 1);
    var end = Math.min(totalPages, start + 2);

    for (let i = start; i <= end; i++) {
        html += `<li class="page-item ${i == currentPage ? 'active' : ''}">
<a class="page-link" onclick="loadDriverData(${i})">${i}</a>
</li>`;
    }

    if (currentPage < totalPages) {

        html += `<li class="page-item">
<a class="page-link" onclick="loadDriverData(${currentPage + 1})">&raquo;</a>
</li>`;


    }

    document.getElementById("pagination2").innerHTML = html;

}

function loadChooser() {

    var request = new XMLHttpRequest();
    request.open("GET", "loadChooserDataProcess.php", true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);
            var html1 = '<option value="0">Choose Now</option>';
            data.drivers.forEach(function (d) {
                html1 += `
                <option value="${d.id}">${d.name} (${d.phone})</option>
                `;
            });
            document.getElementById("driversSelector").innerHTML = html1;
            var html2 = '<option value="0">Choose Now</option>';
            data.ambulances.forEach(function (a) {
                html2 += `
                <option value="${a.id}">${a.v_number}</option>
                `;
            });
            document.getElementById("ambulancesSelector").innerHTML = html2;
            var html3 = '<option value="0">Choose Now</option>';
            data.district.forEach(function (di) {
                html3 += `
                <option value="${di.id}">${di.name}</option>
                `;
            });
            document.getElementById("districtSelector").innerHTML = html3;

        }
    }
    request.send();

}


function loadCities() {

    var request = new XMLHttpRequest();
    request.open("GET", "loadChooserDataProcess.php", true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);

            var html3 = '<option value="0">Choose Now</option>';
            data.district.forEach(function (di) {
                html3 += `
                <option value="${di.id}">${di.name}</option>
                `;
            });
            document.getElementById("districtSelector1").innerHTML = html3;
            document.getElementById("districtSelector2").innerHTML = html3;

        }
    }
    request.send();

}

function loadAdminRoalAndCity() {

    var request = new XMLHttpRequest();
    request.open("GET", "loadChooserDataProcess.php", true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);

            var html3 = '<option value="0">Choose Now</option>';
            data.role.forEach(function (r) {
                html3 += `
                <option value="${r.id}">${r.name}</option>
                `;
            });
            document.getElementById("roleSelector1").innerHTML = html3;

            var html4 = '<option value="0">Choose Now</option>';
            data.district.forEach(function (d) {
                html4 += `
                <option value="${d.id}">${d.name}</option>
                `;
            });
            document.getElementById("citySelector1").innerHTML = html4;

        }
    }
    request.send();

}

function registerAdmin() {

    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var role = document.getElementById("roleSelector1").value;
    var password = document.getElementById("password").value;
    var city = document.getElementById("citySelector1").value;

    var form = new FormData();
    form.append("n", name);
    form.append("e", email);
    form.append("r", role);
    form.append("p", password);
    form.append("c", city);

    var request = new XMLHttpRequest();
    request.open("POST", "registerAdminProcess.php", true);
    request.onreadystatechange = function () {
        var response = request.responseText;
        if (response == "success") {

            document.getElementById("toast-body").innerHTML = "Successfuly Registered";
            document.getElementById("toast-body").className = "toast-body text-white";
            var ToastElement = document.getElementById("myToast");
            var toast = new bootstrap.Toast(ToastElement);
            ToastElement.className = "toast bg-success"
            toast.show();


            setInterval(function () {
                window.location.reload();
            }, 1500);

        } else {
            document.getElementById("toast-body").innerHTML = response;
            document.getElementById("toast-body").className = "toast-body text-white";
            var ToastElement = document.getElementById("myToast");
            var toast = new bootstrap.Toast(ToastElement);
            ToastElement.className = "toast bg-danger"
            toast.show();
        }
    }
    request.send(form);

}


function loadAdminData(page) {

    var request = new XMLHttpRequest();
    request.open("GET", "loadAdminDataProcess.php?page=" + page, true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);
            let html = "";
            data.admin.forEach(function (a) {

                if (a.status == 1) {
                    var status = `<span class="badge bg-success">Active</span>`;
                } else {
                    status = `<span class="badge bg-danger">Deactive</span>`;
                }

                if (a.admin_role_id == 1) {
                    var role = `Super Admin`;
                } else {
                    role = `Admin`;
                }

                html += `
 <tr>
            <td>${a.id}</td>
            <td>${a.name}</td>
            <td>${a.email}</td>
            <td>${a.district_name}</td>
            <td>${role}</td>
            <td>${status}</td>
            <td class="d-none"> <button class="btn btn-sm btn-danger">Delete</button></td>
        
        </tr>
`;
            });
            document.getElementById("tableData1").innerHTML = html;
            renderAdminPagination(data.totalPages, data.currentPage);
        }
    }
    request.send();

}

function renderAdminPagination(totalPages, currentPage) {

    var html = "";

    if (currentPage > 1) {
        html += `<li class="page-item">
<a class="page-link" onclick="loadAdminData(${currentPage - 1})">&laquo;</a>
</li>`;
    }

    var start = Math.max(1, currentPage - 1);
    var end = Math.min(totalPages, start + 2);

    for (let i = start; i <= end; i++) {
        html += `<li class="page-item ${i == currentPage ? 'active' : ''}">
<a class="page-link" onclick="loadAdminData(${i})">${i}</a>
</li>`;
    }

    if (currentPage < totalPages) {

        html += `<li class="page-item">
<a class="page-link" onclick="loadAdminData(${currentPage + 1})">&raquo;</a>
</li>`;


    }

    document.getElementById("pagination2").innerHTML = html;

}

function adminLogin() {

    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;

    var form = new FormData();
    form.append("e", email);
    form.append("p", password);

    var request = new XMLHttpRequest();
    request.open("POST", "adminLoginProcess.php", true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("toast-body").innerHTML = "Successful";
                document.getElementById("toast-body").className = "toast-body text-white";
                var ToastElement = document.getElementById("myToast");
                var toast = new bootstrap.Toast(ToastElement);
                ToastElement.className = "toast bg-success"
                toast.show();


                setInterval(function () {
                    window.location = "dashboard.php";
                }, 1500);
            } else {
                document.getElementById("toast-body").innerHTML = response;
                document.getElementById("toast-body").className = "toast-body text-white";
                var ToastElement = document.getElementById("myToast");
                var toast = new bootstrap.Toast(ToastElement);
                ToastElement.className = "toast bg-danger"
                toast.show();
            }
        }
    }
    request.send(form);

}



function SaveTodayDrivers() {

    var ambulance = document.getElementById("ambulancesSelector").value;
    var driver = document.getElementById("driversSelector").value;

    if (ambulance == 0) {
        document.getElementById("toast-body").innerHTML = "Please Select Ambulance";
        document.getElementById("toast-body").className = "toast-body text-white";
        var ToastElement = document.getElementById("myToast");
        var toast = new bootstrap.Toast(ToastElement);
        ToastElement.className = "toast bg-danger"
        toast.show();
    } else if (driver == 0) {
        document.getElementById("toast-body").innerHTML = "Please Select Driver";
        document.getElementById("toast-body").className = "toast-body text-white";
        var ToastElement = document.getElementById("myToast");
        var toast = new bootstrap.Toast(ToastElement);
        ToastElement.className = "toast bg-danger"
        toast.show();
    } else {

        var form = new FormData();
        form.append("a", ambulance);
        form.append("d", driver);

        var request = new XMLHttpRequest();
        request.open("POST", "saveTodayDriversProcess.php", true);
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                if (response == "success") {
                    document.getElementById("toast-body").innerHTML = "Successful";
                    document.getElementById("toast-body").className = "toast-body text-white";
                    var ToastElement = document.getElementById("myToast");
                    var toast = new bootstrap.Toast(ToastElement);
                    ToastElement.className = "toast bg-success"
                    toast.show();


                    setInterval(function () {
                        window.location.reload();
                    }, 1500);
                } else {
                    document.getElementById("toast-body").innerHTML = response;
                    document.getElementById("toast-body").className = "toast-body text-white";
                    var ToastElement = document.getElementById("myToast");
                    var toast = new bootstrap.Toast(ToastElement);
                    ToastElement.className = "toast bg-danger"
                    toast.show();
                }
            }
        }
        request.send(form);

    }


}

function loadTodayDriversData(page) {

    var request = new XMLHttpRequest();
    request.open("GET", "loadTodayDriversDataProcess.php?page=" + page, true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);
            let html = "";
            data.today_drivers.forEach(function (td) {

                if (td.status == 1) {
                    var status = `<span class="badge bg-success">Active</span>`;
                    var action = `<button class="btn btn-sm btn-danger">Deactiv Now</button>`;
                } else {
                    status = `<span class="badge bg-danger">Deactive</span>`;
                    action = `<button class="btn btn-sm btn-success">Activ Now</button>`;
                }

                html += `
<tr>
<td>${td.id}</td>
<td>${td.v_number}</td>
<td>${td.name}</td>
<td>${td.phone}</td>
<td>${status}</td>
<td class="d-none">${action}</td>
</tr>
`;
            });
            document.getElementById("tableData").innerHTML = html;
            renderTodayDriversPagination(data.totalPages, data.currentPage);
        }
    }
    request.send();

}

function renderTodayDriversPagination(totalPages, currentPage) {

    var html = "";

    if (currentPage > 1) {
        html += `<li class="page-item">
<a class="page-link" onclick="loadTodayDriversData(${currentPage - 1})">&laquo;</a>
</li>`;
    }

    var start = Math.max(1, currentPage - 1);
    var end = Math.min(totalPages, start + 2);

    for (let i = start; i <= end; i++) {
        html += `<li class="page-item ${i == currentPage ? 'active' : ''}">
<a class="page-link" onclick="loadTodayDriversData(${i})">${i}</a>
</li>`;
    }

    if (currentPage < totalPages) {

        html += `<li class="page-item">
<a class="page-link" onclick="loadTodayDriversData(${currentPage + 1})">&raquo;</a>
</li>`;


    }

    document.getElementById("pagination2").innerHTML = html;

}


function loadEmergencyRequest(){

    var request = new XMLHttpRequest();
    request.open("GET", "loadEmergencyRequestDataProcess.php", true);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            var data = JSON.parse(response);

            var html = '';
            data.request.forEach(function (r) {

                if(r.blood_group){
                    var blood_group = r.blood_group;
                }

                if(r.image_url){
                    var image_url = r.image_url;
                    var ibtn = `<button class="btn btn-primary mt-3" onclick="openImageModal(${r.id});">View Submitted Documents</button>`;
                }

                html += `
                <div class="col-sm-12 col-md-6 col-lg-3 p-3" style="background-color: lightgray; border-radius: 10px;">
            <p>Patient Name : ${r.name}</p>
            <p>Age : ${r.age}</p>
            <p>Blood Group : ${blood_group || 'Not specified'}</p>
            <p>Condition :</p>
            <textarea class="form-control" rows="3">${r.condition}</textarea>
            <p>Reply :</p>
            <textarea class="form-control" rows="3" id="replyText${r.id}" placeholder="Enter your reply here..."></textarea>
            <button class="btn btn-danger mt-3" onclick="submitEmergencyRequestReply(${r.id})">Submit Emergency Request</button>
            ${ibtn || ''}
        </div>

        <div class="modal" tabindex="-1" id="imageModal${r.id}">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Uploaded Image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <img src="../healthcare_api/uploads/${image_url}" class="img-fluid" alt="Image${r.id}">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


                `;
            });
            document.getElementById("emergencyRequests").innerHTML = html;
        }
    }
    request.send();

}

function openImageModal(id){
    var myModal = new bootstrap.Modal(document.getElementById('imageModal'+id));
    myModal.show();
}

function submitEmergencyRequestReply(id){

    var reply = document.getElementById("replyText"+id).value;

    var form = new FormData();
    form.append("id", id);
    form.append("reply", reply);    

    var request = new XMLHttpRequest();
    request.open("POST", "submitEmergencyRequestReplyProcess.php", true);   
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            window.location.reload(); 
        }
    }
    request.send(form);


}