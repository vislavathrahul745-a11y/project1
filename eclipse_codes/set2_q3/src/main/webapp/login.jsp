<%@ page language="java" %>

<html>
<body>

<%

String username = request.getParameter("username");
String password = request.getParameter("password");


// checking login details

if(username.equals("student") && password.equals("1234"))
{

    // creating session

    session.setAttribute("username", username);


    // session timeout 10 minutes

    session.setMaxInactiveInterval(600);


    // redirect to dashboard

    response.sendRedirect("dashboard.jsp");

}

else
{

    out.println("Invalid Username or Password");

}

%>


</body>
</html>