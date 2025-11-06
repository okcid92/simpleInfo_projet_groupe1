import React, { useState, useEffect } from 'react';
import axios from 'axios';

const AdminDashboard = ({ user, logout }) => {
  const [users, setUsers] = useState([]);
  const [messages, setMessages] = useState([]);
  const [newMessage, setNewMessage] = useState('');
  const [newUser, setNewUser] = useState({ name: '', email: '', password: '', role: 'user' });

  useEffect(() => {
    fetchUsers();
    fetchMessages();
  }, []);

  const fetchUsers = async () => {
    try {
      const response = await axios.get(`${process.env.REACT_APP_API_URL}/api/users`, {
        headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
      });
      setUsers(response.data);
    } catch (error) {
      console.error('Erreur lors du chargement des utilisateurs');
    }
  };

  const fetchMessages = async () => {
    try {
      const response = await axios.get(`${process.env.REACT_APP_API_URL}/api/messages`);
      setMessages(response.data);
    } catch (error) {
      console.error('Erreur lors du chargement des messages');
    }
  };

  const createUser = async (e) => {
    e.preventDefault();
    try {
      await axios.post(`${process.env.REACT_APP_API_URL}/api/users`, newUser, {
        headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
      });
      setNewUser({ name: '', email: '', password: '', role: 'user' });
      fetchUsers();
    } catch (error) {
      console.error('Erreur lors de la création de l\'utilisateur');
    }
  };

  const deleteUser = async (id) => {
    try {
      await axios.delete(`${process.env.REACT_APP_API_URL}/api/users/${id}`, {
        headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
      });
      fetchUsers();
    } catch (error) {
      console.error('Erreur lors de la suppression');
    }
  };

  const publishMessage = async (e) => {
    e.preventDefault();
    try {
      await axios.post(`${process.env.REACT_APP_API_URL}/api/messages`, 
        { content: newMessage },
        { headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }}
      );
      setNewMessage('');
      fetchMessages();
    } catch (error) {
      console.error('Erreur lors de la publication');
    }
  };

  return (
    <div className="admin-dashboard">
      <header>
        <h1>Tableau de bord Admin</h1>
        <button onClick={logout}>Déconnexion</button>
      </header>

      <section>
        <h2>Créer un utilisateur</h2>
        <form onSubmit={createUser}>
          <input
            type="text"
            placeholder="Nom"
            value={newUser.name}
            onChange={(e) => setNewUser({...newUser, name: e.target.value})}
            required
          />
          <input
            type="email"
            placeholder="Email"
            value={newUser.email}
            onChange={(e) => setNewUser({...newUser, email: e.target.value})}
            required
          />
          <input
            type="password"
            placeholder="Mot de passe"
            value={newUser.password}
            onChange={(e) => setNewUser({...newUser, password: e.target.value})}
            required
          />
          <select
            value={newUser.role}
            onChange={(e) => setNewUser({...newUser, role: e.target.value})}
          >
            <option value="user">Utilisateur</option>
            <option value="admin">Admin</option>
          </select>
          <button type="submit">Créer</button>
        </form>
      </section>

      <section>
        <h2>Utilisateurs</h2>
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Email</th>
              <th>Rôle</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {users.map(u => (
              <tr key={u.id}>
                <td>{u.name}</td>
                <td>{u.email}</td>
                <td>{u.role}</td>
                <td>
                  <button onClick={() => deleteUser(u.id)}>Supprimer</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </section>

      <section>
        <h2>Publier un message</h2>
        <form onSubmit={publishMessage}>
          <textarea
            value={newMessage}
            onChange={(e) => setNewMessage(e.target.value)}
            placeholder="Votre message..."
            required
          />
          <button type="submit">Publier</button>
        </form>
      </section>

      <section>
        <h2>Messages publiés</h2>
        {messages.map(msg => (
          <div key={msg.id} className="message">
            <p>{msg.content}</p>
            <small>Par {msg.author} le {new Date(msg.created_at).toLocaleDateString()}</small>
          </div>
        ))}
      </section>
    </div>
  );
};

export default AdminDashboard;