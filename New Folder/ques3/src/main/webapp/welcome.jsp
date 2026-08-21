
<%@ page import="java.util.*" %>

<html>
<head>
    <title>Logout</title>
</head>
<body>

<%
    String name = (String) session.getAttribute("name");
    Date startTime = (Date) session.getAttribute("startTime");

    Date endTime = new Date();

    long duration = endTime.getTime() - startTime.getTime();

    // Convert to seconds
    long seconds = duration / 1000;

    session.invalidate(); // destroy session
%>

<h2>Thank You, <%= name %> </h2>

<h3>You used the application for <%= seconds %> seconds</h3>

</body>
</html>