<%@ Page Language="C#" AutoEventWireup="true" CodeBehind="Welcome.aspx.cs" Inherits="BookManagement.Welcome" %>

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">
<head runat="server">
    <title></title>
</head>
<body>
    <form id="form1" runat="server">
        <h2>Welcome, <asp:Literal ID="litUsername" runat="server" /> </h2>

        <p>
            You have visited this page :
            <strong>
                <asp:Literal ID="litCount" runat="server" />    
            </strong> Times
        </p>

        <p>
            <asp:HyperLink NavigateUrl="Welcome.aspx" runat="server">Refresh to increase count.</asp:HyperLink>
        </p>

        <p>
            <asp:HyperLink NavigateUrl="ViewBooks.aspx" runat="server">View Books</asp:HyperLink>
            &nbsp; &nbsp;
            <asp:Button ID="btnLogout" runat="server" OnClick="btnLogout_Click" Text="Logout" />
        </p>
        
    </form>
</body>
</html>
