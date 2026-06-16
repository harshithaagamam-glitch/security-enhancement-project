function validateForm()
{
    
let name=document.forms["myForm"]["name"].value;

let email=document.forms["myForm"]["email"].value;

let password=document.forms["myForm"]["password"].value;



if(name=="")
{
alert("Name cannot be empty");
return false;
}


if(email=="")
{
alert("Email cannot be empty");
return false;
}


let emailPattern=
/^[^\s@]+@[^\s@]+\.[^\s@]+$/;


if(!email.match(emailPattern))
{
alert("Enter valid email");

return false;
}


if(password.length<6)
{
alert(
"Password must contain minimum 6 characters"
);

return false;
}


return true;

}