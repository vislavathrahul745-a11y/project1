<html>

<body>


<%

String username = request.getParameter("username");

String password = request.getParameter("password");



if(username.equals("admin") && password.equals("1234"))
{


Cookie ck = new Cookie("username", username);



ck.setMaxAge(24*60*60);



response.addCookie(ck);



response.sendRedirect("welcome.jsp");


}

else
{


out.println("Invalid Username or Password");


}


%>


</body>

</html>