<html>

<body>


<h2>


<%

String user="";

Cookie cookies[] = request.getCookies();



if(cookies != null)
{


for(Cookie c:cookies)
{


if(c.getName().equals("username"))
{

user=c.getValue();

}


}


}


%>



Welcome <%=user%>


</h2>


</body>

</html>