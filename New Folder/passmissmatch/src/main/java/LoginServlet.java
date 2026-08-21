import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.WebServlet;
import java.io.*;
import java.sql.*;

@WebServlet("/LoginServlet")
public class LoginServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws IOException, ServletException {

        String uname = request.getParameter("username");
        String pass = request.getParameter("password");

        try {
            Class.forName("com.mysql.cj.jdbc.Driver");

            Connection con = DriverManager.getConnection(
                "jdbc:mysql://localhost:3306/userdb", "root", "root");

            PreparedStatement ps = con.prepareStatement(
                "SELECT * FROM users WHERE username=?");

            ps.setString(1, uname);
            ResultSet rs = ps.executeQuery();

            if (rs.next()) {
                String dbPass = rs.getString("password");
                String fullname = rs.getString("fullname");

                if (pass.equals(dbPass)) {
                    // SUCCESS
                    request.setAttribute("name", fullname);
                    RequestDispatcher rd = request.getRequestDispatcher("welcome.jsp");
                    rd.forward(request, response);

                } else {
                    // PASSWORD MISMATCH
                    response.getWriter().println("<h2>Password Mismatch</h2>");
                }

            } else {
                // USER NOT FOUND → GO TO REGISTER
                HttpSession session = request.getSession();
                session.setAttribute("username", uname);
                session.setAttribute("password", pass);

                response.sendRedirect("register.jsp");
            }

            con.close();

        } catch (Exception e) {
            response.getWriter().println(e);
        }
    }
}