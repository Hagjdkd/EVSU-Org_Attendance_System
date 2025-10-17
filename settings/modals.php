<!-- Update Points Option Modal -->
<div class="modal fade" id="updatePointsOptionModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="updatePointsOption" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updatePointsOption">Update Points</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <button type="button" style="width:80%" class="btn btn-success" onclick="showUpdatePointsModal('add_single')">Add Points for One Student</button>
                <button type="button" style="width:80%" class="btn btn-danger" onclick="showUpdatePointsModal('deduct_single')">Deduct Points for One Student</button>
                <button type="button" style="width:80%" class="btn btn-success" onclick="showUpdatePointsModal('add_all')">Add Points for All Students</button>
                <button type="button" style="width:80%" class="btn btn-danger" onclick="showUpdatePointsModal('deduct_all')">Deduct Points for All Students</button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Update Points Modal -->
<div class="modal fade" id="updatePointsModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="updatePoints" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updatePoints">Update Points</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="updatePointsForm" action="../endpoint/update-points.php" method="POST">
                    <input type="hidden" id="actionType" name="action">
                    <!-- Student ID -->
                    <div class="form-group">
                        <label for="studentID">Student ID:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="studentID"
                            name="student_id"
                            readonly
                            placeholder="XXXX-XXXXX"
                            maxlength="10"
                        >
                        <div id="studentIDError" class="text-danger" style="display: none;">Invalid student ID.</div>
                    </div>
                    <div class="form-group">
                        <label for="pointsAmount">Points:</label>
                        <input type="number" class="form-control" id="pointsAmount" name="points" required>
                    </div>
                    <div class="form-group">
                        <label for="pointsInfo">Information:</label>
                        <input type="type" class="form-control" id="pointsInfo" name="info" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-dark">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- About VSU Modal -->
    <div class="modal fade" id="aboutVSU" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="aboutUs" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width: 60%;">
            <div class="modal-content">
                <div class="modal-header">
                    
                    <h3 class="modal-title" id="aboutUsModalLabel"><img src="../img/org_logo.png" alt="CTEAS-SSC Logo" class="rounded-circle" width="50" height="50" style="box-shadow: 0 0 10px #F4BC06;">EASTERN VISAYAS STATE UNIVERSITY!</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h3>Vision</h3>
                    <p>A premier institution of learning in the ASEAN region by 2040.</p>

                    <h3>Mission</h3>
                    <p>Develop Competent and Productive Professionals with Positive Values for Sustainable Development.</p>

                    <h3>Core Values</h3>
                    <p>
                        <strong>E-Excellence</strong>
                    </p>
                    <p>
                        <strong>V-Virtue</strong> 
                    </p>
                    <p>
                        <strong>S-Service</strong>
                    <p>
                        <strong>U-Unity</strong> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- About Us Modal -->
    <div class="modal fade" id="aboutUs" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="aboutUs" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width: 60%;">
            <div class="modal-content">
                <div class="modal-header">
                    
                    <h3 class="modal-title" id="aboutUsModalLabel"><img src="../img/org_logo.png" alt="CTEAS-SSC Logo" class="rounded-circle" width="50" height="50" style="box-shadow: 0 0 10px #D00000;"> BSIT SSG 2025!</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h3>The Officers</h3>
                    <p>Who worked hand in hand to plan everything out.</p>
                    <br>
                    <h4>President</h4>
                    <p>JOHN ROQUE ABINA</p>
                    <h4>Vice-President</h4>
                    <p>GREG ANTOYA</p>
                    <h4>Senators</h4>
                    <p>Rommel Del Rosario</p>
                    <p>Arantia Grabriola</p>
                    <h4>BSIT-REPRESENTATIVE</h4>
                    <p>Meljam Torrecampo</p>
                    <h4>Commissioners</h4>
                    <p>Christian Coqiat</p>
                    <p>Miken Karl de Dios</p>
                    <p>Rai Anjela</p>
                    <p>Ian Lauzon</p>
                    <p>Adrian Jaoud Trinidad</p>
                    <p>Brint Jim</p>
                    <p>Nicole Vacal</p>
                    <p>Emman Villarino</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Modal -->
    <div class="modal fade" id="notificationModal" tabindex="-1" role="dialog" aria-labelledby="notificationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notificationModalLabel">Notification</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="notificationMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    
<!-- Update Modal -->
<div class="modal fade" id="updateStudentModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="updateStudent" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateStudent">Update Student</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="../endpoint/update-student.php" method="POST">
                    <div class="form-group">
                        <label for="updateStudentId">Student ID:</label>
                        <input type="text" class="form-control" id="updateStudentId" name="student_id" readonly>
                    </div>
                    <div class="form-group">
                        <label for="updateFirstName">First Name:</label>
                        <input type="text" class="form-control" id="updateFirstName" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="updateMiddleName">Middle Name:</label>
                        <input type="text" class="form-control" id="updateMiddleName" name="middle_name">
                    </div>
                    <div class="form-group">
                        <label for="updateLastName">Last Name:</label>
                        <input type="text" class="form-control" id="updateLastName" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label for="updateCourse">College:</label>
                        <input type="text" class="form-control" id="updateCourse" name="course" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="updateYear">Year:</label>
                        <select class="form-control" id="updateYear" name="year" required>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="updateSection">Block:</label>
                        <input type="text" class="form-control" id="updateSection" name="section" required>
                    </div>
                    <div class="form-group">
                        <label for="updatePayment">Payment:</label>
                        <select class="form-control" id="updatePayment" name="payment" required>
                            <option value="0">--</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-dark">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addStudentModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="addStudent" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudent">Add Student</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="../endpoint/add-student.php" method="POST" id="addStudentForm">
                    <!-- Student ID -->
                    <div class="form-group">
                        <label for="student_ID">Student ID:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="student_ID"
                            name="student_id"
                            required
                            placeholder="XX-XX-XXXXX"
                            maxlength="11"
                        >
                        <div id="student_IDError" class="text-danger" style="display: none;">Invalid student ID.</div>
                    </div>

                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="firstName">First Name:</label>
                        <input type="text" class="form-control" id="firstName" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="middleName">Middle Name:</label>
                        <input type="text" class="form-control" id="middleName" name="middle_name">
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name:</label>
                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                    </div>

                    <!-- Department -->
                    <div class="form-group">
                        <label for="course">College:</label>
                        <input type="text" class="form-control" id="course" name="course" value="" required readonly>
                    </div>

                    <!-- Year -->
                    <div class="form-group">
                        <label for="updateYear">Year:</label>
                        <select class="form-control" id="updateYear" name="year" required>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                        </select>
                    </div>

                    <!-- Section -->
                    <div class="form-group">
                        <label for="section">Block:</label>
                        <input type="text" class="form-control" id="section" name="section" required>
                    </div>

                    <!-- Payment -->
                    <div class="form-group">
                        <label for="payment">Payment:</label>
                        <select class="form-control" id="payment" name="payment" required>
                            <option value="0">--</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary form-control qr-generator" onclick="validateAndGenerateQrCode()">Generate QR Code</button>

                        <div class="qr-con text-center" style="display: none;">
                            <input type="hidden" class="form-control" id="generatedCode" name="generated_code">
                            <p>Scan the QR code:</p>
                            <img class="mb-4" src="" id="qrImg" alt="">
                        </div>
                        <div class="modal-footer modal-close" style="display: none;">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-dark">Add Student</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
function validateAndGenerateQrCode() {
    const studentID = document.getElementById('student_ID').value;
    const firstName = document.getElementById('firstName').value;
    const lastName = document.getElementById('lastName').value;
    const section = document.getElementById('section').value;
    const payment = document.getElementById('payment').value;
    const qrImg = document.getElementById('qrImg');
    const qrGeneratorButton = document.querySelector('.qr-generator');

    // Validate required fields and payment
    if (!validateStudentID() || !firstName || !lastName || !section || payment === '0') {
        alert("Please fill out all required fields correctly and ensure payment is not 0.");
        return;
    }

    // AJAX request to check if student ID exists
    $.ajax({
        url: '../endpoint/check-student-id.php',
        type: 'POST',
        data: { student_id: studentID },
        success: function(response) {
            if (response === 'exists') {
                alert("Student ID already exists. Cannot proceed.");
            } else {
                // Generate a random code
                let text = generateRandomCode(10);
                $("#generatedCode").val(text);

                // Display QR code
                const apiUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(text)}`;
                qrImg.src = apiUrl;
                document.querySelector('.modal-close').style.display = '';
                document.querySelector('.qr-con').style.display = '';
                qrGeneratorButton.style.display = 'none';
            }
        },
        error: function() {
            alert('Error checking student ID existence.');
        }
    });
}

function validateStudentID() {
    const studentID = document.getElementById('student_ID').value;
    const errorDiv = document.getElementById('student_IDError');

    // Validate the format
    const pattern = /^\d{4}-\d{5}$/;
    if (pattern.test(studentID)) {
        errorDiv.style.display = 'none';
        return true;
    } else {
        errorDiv.style.display = 'block';
        return false;
    }
}

document.getElementById('student_ID').addEventListener('input', function (event) {
    let input = event.target;
    let value = input.value;

    // Remove all non-numeric characters
    value = value.replace(/[^0-9]/g, '');

    // Format as 2023-08861
    let formattedValue = '';
    if (value.length > 0) {
        formattedValue += value.slice(0, 4);
    }
    if (value.length > 4) {
        formattedValue += '-' + value.slice(4, 9);
    }

    input.value = formattedValue;
    validateStudentID();
});
// Restrict input to numbers and dashes only
document.getElementById('student_ID').addEventListener('keypress', function (event) {
    const allowedChars = /[0-9-]/;
    if (!allowedChars.test(event.key) && event.key !== 'Backspace') {
        event.preventDefault();
    }
});

// Initial validation on page load
validateStudentID();


function validateFormFields() {
    const firstName = document.getElementById('firstName').value;
    const lastName = document.getElementById('lastName').value;
    const section = document.getElementById('section').value;
    const payment = document.getElementById('payment').value;

    const qrGeneratorButton = document.querySelector('.qr-generator');

    if (firstName && lastName && section && payment !== '0') {
        qrGeneratorButton.disabled = false;
    } else {
        qrGeneratorButton.disabled = true;
    }
}

// Attach validation to all input fields
document.getElementById('firstName').addEventListener('input', validateFormFields);
document.getElementById('lastName').addEventListener('input', validateFormFields);
document.getElementById('section').addEventListener('input', validateFormFields);
document.getElementById('payment').addEventListener('change', validateFormFields);

// Initial validation
validateFormFields();

function generateRandomCode(length) {
    const characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
    let randomString = '';

    for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * characters.length);
        randomString += characters.charAt(randomIndex);
    }

    return randomString;
}

function showUpdatePointsModal(actionType) {
        document.getElementById('actionType').value = actionType;
        if (actionType === 'add_single' || actionType === 'deduct_single') {
            document.getElementById('studentID').removeAttribute('readonly');
        } else {
            document.getElementById('studentID').setAttribute('readonly', 'readonly');
        }
        $('#updatePointsOptionModal').modal('hide');
        $('#updatePointsModal').modal('show');
    }
    
</script>