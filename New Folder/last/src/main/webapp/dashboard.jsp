<%@ page session="true" %>
<%
    String user = (String) session.getAttribute("user");

    if(user == null){
        response.sendRedirect("login.html");
        return;
    }
%>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <%= user %>!</h2>
<p>This is your dashboard.</p>

<a href="logout.jsp">Logout</a>

</body>
</html>