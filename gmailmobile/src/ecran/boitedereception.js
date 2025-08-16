import React, { useEffect, useState } from 'react';
import { View, FlatList, RefreshControl } from 'react-native';
import clientApi from '../services/api';
import ElementDuMessage from '../composants/ElementDuMessage';

export default function BoiteDeReception() {
  const [messages, setMessages] = useState([]);
  const [rafraichir, setRafraichir] = useState(false);

  const charger = async () => {
    setRafraichir(true);
    const r = await clientApi.get('/messages/reception');
    setMessages(r.data);
    setRafraichir(false);
  };

  useEffect(() => { charger(); }, []);

  return (
    <View style={{ flex: 1 }}>
      <FlatList
        data={messages}
        keyExtractor={(m) => String(m.id)}
        renderItem={({ item }) => <ElementDuMessage message={item} />}
        refreshControl={<RefreshControl refreshing={rafraichir} onRefresh={charger} />}
      />
    </View>
  );
}
