

import jakarta.servlet.ServletException;

import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import java.io.IOException;
import java.io.PrintWriter;

/**
 * Servlet implementation class lab3package
 */
@WebServlet("/lab3package")
public class lab3package extends HttpServlet {
	private static final long serialVersionUID = 1L;
       
    /**
     * @see HttpServlet#HttpServlet()
     */
    public lab3package() {
        super();
        // TODO Auto-generated constructor stub
    }

	/**
	 * @see HttpServlet#doGet(HttpServletRequest request, HttpServletResponse response)
	 */
	protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
		// TODO Auto-generated method stub
		response.getWriter().append("Served at: ").append(request.getContextPath());
	}

	/**
	 * @see HttpServlet#doPost(HttpServletRequest request, HttpServletResponse response)
	 */
	public void doPost(HttpServletRequest req, HttpServletResponse res) throws ServletException, IOException {
		PrintWriter out=res.getWriter();
		res.setContentType("text/html");
		Integer num1=Integer.parseInt(req.getParameter("num1"));
		Integer num2=Integer.parseInt(req.getParameter("num2"));
		String op=req.getParameter("operator");
		
		Integer resu=0;
		switch(op) {
		case "+" :resu=num1+num2;
		break;
		case "-" :resu=num1-num2;
		break;
		case "*" :resu=num1*num2;
		break;
		case "/" :if(num2!=0) {
			resu=num1/num2;
		}
		else {
			resu=0;
		}
		
		}
		out.print("num1:"+num1+"num2:"+num2+"result for operator"+op+"was"+resu);
		
		
	}

}
