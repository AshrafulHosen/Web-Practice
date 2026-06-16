using System;
using System.Collections.Generic;
using System.Linq;
using System.Net;
using System.Web;
using System.Web.UI;
using System.Web.UI.WebControls;

namespace BookManagement
{
    public partial class Welcome : System.Web.UI.Page
    {
        protected void Page_Load(object sender, EventArgs e)
        {
            if(Session["IsLoggedIn"] == null || (bool)Session["IsLoggedIn"] != true)
            {
                Response.Redirect("Login.aspx");
                return;
            }

            if(Session["VisitCount"] == null)
            {
                Session["VisitCount"] = 1;
            }
            else
            {
                Session["VisitCount"] = (int)Session["VisitCount"] + 1;
            }

            litUsername.Text = Session["Username"].ToString();
            litCount.Text = Session["VisitCount"].ToString();
        }

        protected void btnLogout_Click(object sender, EventArgs e)
        {
            Session.Clear();
            Session.Abandon();

            Response.Redirect("Login.aspx");
        }
    }
}