import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.WebServlet;
import java.io.*;
import java.util.Date;

@WebServlet("/logout")
public class LogoutServlet extends HttpServlet {

    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws IOException {

        // Get existing session (do NOT create new)
        HttpSession session = request.getSession(false);

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        if (session != null) {

            String name = (String) session.getAttribute("name");
            Date startTime = (Date) session.getAttribute("startTime");

            Date endTime = new Date();

            long duration = (endTime.getTime() - startTime.getTime()) / 1000;

            out.println("<h2>Thank You " + name + "</h2>");
            out.println("<p>Session Duration: " + duration + " seconds</p>");

            session.invalidate(); // destroy session

        } else {
            out.println("<h2>No active session</h2>");
        }
    }
}
