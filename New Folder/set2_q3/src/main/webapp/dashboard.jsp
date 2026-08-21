<%@ page language="java" %>

<html>
<body>


<%

String user = (String)session.getAttribute("username");


if(user == null)
{

    response.sendRedirect("login.html");

}

else
{

%>


<h1>
Welcome <%= user %>
</h1>


<p>
You are logged into Student Portal
</p>


<%

}

%>


</body>
</html>