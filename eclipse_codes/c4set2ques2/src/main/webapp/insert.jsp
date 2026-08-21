<%@ page import="java.sql.*" %>


<%@ include file="db.jsp" %>



<%

String name =
request.getParameter("name");


String email =
request.getParameter("email");


String comments =
request.getParameter("comments");


String complainttype = 
request.getParameter("complainttype");


String sql =
"insert into complaints(name,email,comments,complainttype) values(?,?,?,?)";



PreparedStatement ps =
con.prepareStatement(sql);



ps.setString(1,name);

ps.setString(2,email);

ps.setString(3,comments);

ps.setString(4,complainttype);



int result =
ps.executeUpdate();



if(result>0)
{

out.println("Feedback Submitted Successfully");


}

else
{

out.println("Failed");

}



con.close();


%>