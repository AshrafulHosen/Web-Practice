<%@ Page Language="C#" AutoEventWireup="true" CodeBehind="Login.aspx.cs" Inherits="BookManagement.Login" %>

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">
<head runat="server">
    <title></title>
</head>
<body>
    <form id="form1" runat="server">
        <h2>
            Login
        </h2>

        <div>
            <label>Username</label>
            <asp:TextBox ID="txtUsername" runat="server" placeholder="author" />
        </div>

         <div>
            <label>Password</label>
            <asp:TextBox ID="txtPass" runat="server" placeholder="author123" TextMode="Password" />
        </div>

        <asp:Button ID="btnLogin" runat="server" OnClick="btnLogin_Click" Text="Login" />

    </form>
</body>
</html>
