<%@ page import="java.sql.*" %>


<%@ include file="db.jsp" %>



<%

String name =
request.getParameter("name");


String email =
request.getParameter("email");


String comments =
request.getParameter("comments");



String sql =
"insert into feedback(name,email,comments) values(?,?,?)";



PreparedStatement ps =
con.prepareStatement(sql);



ps.setString(1,name);

ps.setString(2,email);

ps.setString(3,comments);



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