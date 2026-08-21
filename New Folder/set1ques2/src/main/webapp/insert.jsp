<%@ page import="java.sql.*" %>

<%@ include file="db.jsp" %>


<%

String id=request.getParameter("id");

String name=request.getParameter("name");

String email=request.getParameter("email");

String dept=request.getParameter("dept");



if(id==null || name==null || email==null || dept==null)
{

out.println("All fields required");

}

else
{


try
{


PreparedStatement ps =
con.prepareStatement(
"insert into employees values(?,?,?,?)"
);



ps.setInt(1,Integer.parseInt(id));

ps.setString(2,name);

ps.setString(3,email);

ps.setString(4,dept);



ps.executeUpdate();



out.println("Employee Registered Successfully");


}

catch(Exception e)
{


out.println("Duplicate Employee ID");


}



}


%>