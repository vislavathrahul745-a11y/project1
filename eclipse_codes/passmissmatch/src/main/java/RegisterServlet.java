import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.WebServlet;
import java.io.*;
import java.sql.*;

@WebServlet("/RegisterServlet")
public class RegisterServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws IOException {

        String fullname = request.getParameter("fullname");

        HttpSession session = request.getSession();
        String uname = (String) session.getAttribute("username");
        String pass = (String) session.getAttribute("password");

        try {
            Class.forName("com.mysql.cj.jdbc.Driver");

            Connection con = DriverManager.getConnection(
                "jdbc:mysql://localhost:3306/userdb", "root", "root");

            PreparedStatement ps = con.prepareStatement(
                "INSERT INTO users VALUES(?,?,?)");

            ps.setString(1, uname);
            ps.setString(2, pass);
            ps.setString(3, fullname);

            ps.executeUpdate();

            response.getWriter().println("<h2>Registration Successful</h2>");
            response.getWriter().println("<a href='index.html'>Login Now</a>");

            con.close();

        } catch (Exception e) {
            response.getWriter().println(e);
        }
    }
}
