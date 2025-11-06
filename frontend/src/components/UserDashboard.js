import React, { useState, useEffect } from 'react';
import axios from 'axios';

const UserDashboard = ({ user, logout }) => {
  const [messages, setMessages] = useState([]);

  useEffect(() => {
    fetchMessages();
  }, []);

  const fetchMessages = async () => {
    try {
      const response = await axios.get(`${process.env.REACT_APP_API_URL}/api/messages`);
      setMessages(response.data);
    } catch (error) {
      console.error('Erreur lors du chargement des messages');
    }
  };

  return (
    <div className="user-dashboard">
      <header>
        <h1>Bienvenue {user.name}</h1>
        <button onClick={logout}>Déconnexion</button>
      </header>

      <section>
        <h2>Messages</h2>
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

export default UserDashboard;