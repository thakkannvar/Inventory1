 function isInputNumber(evt)
 {
   var keyCode = (evt.which) ? evt.which : evt.keyCode;
  
    if ((keyCode < 65 || keyCode > 90) && (keyCode > 31 && (keyCode < 48 || keyCode > 57)) && keyCode != 32 && keyCode!=8 && keyCode!=6 && keyCode!=9)
    {
        evt.preventDefault();
    }
    
                
 }

 function isInputNumberWithDecimal(evt)
 {
    var keyCode = (evt.which) ? evt.which : evt.keyCode;
    
    if ((keyCode < 65 || keyCode > 90) && (keyCode > 31 && (keyCode < 48 || keyCode > 57)) && keyCode != 32 && keyCode!=8 && keyCode!=6 && keyCode!=9 && keyCode!=46 && keyCode!=13)
    {
        evt.preventDefault();
    }
              
 }

 
function ValidateEmail(mail) 
{
 if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(mail))
  {
    return (true)
  }
    alert("You have entered an invalid email address!")
    return (false)
}

function ValidateAlpha(evt)
{
	var keyCode1 = (evt.which) ? evt.which : evt.keyCode;
	if(keyCode1 != 32 && keyCode1!=8 && keyCode1!=6 && keyCode1!=9 && keyCode1!=46 && keyCode1!=13)
	{
      var letters = /^[A-Za-z]+$/;
      var keyChar = String.fromCharCode(evt.which || evt.keyCode);
      if(keyChar.match(letters))
      {
      
      }
      else
      {
        evt.preventDefault();
      }
    }
    
}




function ToUpperCase(idname)
{
  str=document.getElementById(idname).value;
  strupper=str.toUpperCase();
  document.getElementById(idname).value=strupper;
}

// The below two function convert the string to Title Case. Pass the id name to the function. of the onkeyup
function display(idvalue) {
  var id = document.getElementById(idvalue);
  var strvalue = toTitleCase(id.value);
  document.getElementById(idvalue).value=strvalue;

}
function toTitleCase(str) {
  return str.replace(/\w\S*/g, function (txt) {
    return txt.charAt(0).toUpperCase() + txt.substr(1);
  });
}

  // Open Attendance Modal
function openAttendanceModal() {
    loadSidebar('attendance');
    const modal = new bootstrap.Modal(document.getElementById('jobDetailsModal'));
    modal.show();
}

// Open Payroll Modal
function openPayrollModal() {
    loadSidebar('payroll');
    const modal = new bootstrap.Modal(document.getElementById('jobDetailsModal'));
    modal.show();
}

// Logout
function logout() {
    alert("Logging out...");
    window.location.href = "login.html";
}

// Sidebar Data (Declare only once)
const sidebarItems = {
    employee: [
        { name: "Personal Information", file: "employeedetails.php" },
        { name: "Skills & Qualifications", file: "skilldetails.php" }
    ],

    attendance: [
        { name: "Daily Entry", file: "dailyentryprev.php" },
        { name: "Monthly Attendance", file: "empattendance.php" }
    ],

    payroll: [
        { name: "Salary Process", file: "salaryprocess.php" },
        { name: "Muster Roll", file: "musterrollrep.php" }
    ]

    // Add more sections here if needed:
    // leave_management: [...],
    // recruitment: [...],
    // training: [...],
};


// Load Sidebar
function loadSidebar(section) {
    const menuDiv = document.getElementById('sidebar-menu');
    menuDiv.innerHTML = "";

    document.getElementById('main-content').innerHTML = `
        <div class="card p-3">
            <h5>Dashboard</h5>
        </div>
    `;

    sidebarItems[section].forEach(item => {
        const a = document.createElement('a');
        a.href = "#";
        a.innerHTML = item.name;
        a.onclick = (e) => {
            e.preventDefault();
            loadContent(item.file || "", a, item.name);
        };
        menuDiv.appendChild(a);
    });

    document.querySelectorAll('.top-header nav a').forEach(a => a.classList.remove('active'));
    document.getElementById('header-' + section).classList.add('active');
}

// Load Content
function loadContent(file, element, title) {
    if (file) {
        fetch(file)
            .then(response => response.text())
            .then(data => {
                const main = document.getElementById('main-content');
                main.innerHTML = data;
                executeInlineScripts(main);
            })
            .catch(err => {
                document.getElementById('main-content').innerHTML =
                    `<div class="card p-3 text-danger">
                        <h5>Error</h5>
                        <p>Could not load ${title}. (${err})</p>
                     </div>`;
            });
    }
    document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
    element.classList.add('active');
}

// Execute Scripts
function executeInlineScripts(container) {
    const scripts = container.querySelectorAll("script");
    scripts.forEach(script => {
        const newScript = document.createElement("script");
        for (let attr of script.attributes) {
            newScript.setAttribute(attr.name, attr.value);
        }
        newScript.textContent = script.textContent;
        script.parentNode.replaceChild(newScript, script);
    });
}

// Load sidebar
function loadSidebar(section) {
    fetch("sidebars/" + section + ".php")
        .then(res => res.text())
        .then(html => {
            document.getElementById("sidebar-menu").innerHTML = html;
            document.querySelectorAll('.top-header nav a').forEach(a => a.classList.remove('active'));
            document.getElementById("header-" + section).classList.add("active");
            document.getElementById("main-content").innerHTML = `
                <div class="card p-3"><h5>Dashboard</h5><p>${section} menu loaded.</p></div>
            `;
        });
    return false;
}

// Load content
function loadContent(file, el) {
    fetch(file)
        .then(res => res.text())
        .then(html => {
            document.getElementById("main-content").innerHTML = html;
            document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
            el.classList.add('active');
        });
    return false; // prevent default link
}

// Logout
function logout() {
    alert("Logging out…");
    window.location.href = "login.php";
}

function toggleMenu(event, id) {
    event.preventDefault(); // stop page refresh
    
    // collapse all other submenus
    document.querySelectorAll('.submenu').forEach(el => {
        if (el.id !== 'submenu-' + id) {
            el.style.display = "none";
        }
    });

    // toggle the clicked submenu
    let submenu = document.getElementById("submenu-" + id);
    if (submenu) {
        submenu.style.display = submenu.style.display === "flex" ? "none" : "flex";
    }
}

   function IsAlphaNumeric(e)
        {
               var specialKeys = new Array();
                specialKeys.push(8); //Backspace
                specialKeys.push(9); //Tab
                specialKeys.push(46); //Delete
                specialKeys.push(36); //Home
                specialKeys.push(35); //End
                specialKeys.push(37); //Left
                specialKeys.push(39); //Right
                specialKeys.push(45);

                var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
                var ret = ((keyCode >= 45 && keyCode < 47) ||(keyCode >= 48 && keyCode <= 57) || (keyCode >= 65 && keyCode <= 90) ||(keyCode >= 97 && keyCode <= 122) ||
                       (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode)||(keyCode==32));
            document.getElementById("error").style.display = ret ? "none" : "inline";
            return ret;



        }