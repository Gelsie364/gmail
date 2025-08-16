import React from 'react';
import { View, Text, TouchableOpacity, StyleSheet } from 'react-native';

export default function ElementduMessage({ message, onAppuyer }) {
  return (
    <TouchableOpacity
      onPress={() => { if (onAppuyer) onAppuyer(message); }}
      style={styles.carte}
    >
      <Text style={styles.sujet}>{message.sujet}</Text>
      <Text numberOfLines={1} style={styles.contenu}>{message.contenu}</Text>
      <View style={styles.pied}>
        <Text style={styles.meta}>{message.statut === 'lu' ? 'Lu' : 'Non lu'}</Text>
        <Text style={styles.meta}>{new Date(message.date_envoie).toLocaleString()}</Text>
      </View>
    </TouchableOpacity>
  );
}

const styles = StyleSheet.create({
  carte: {
    padding: 12,
    borderBottomWidth: 1,
    borderColor: '#eee',
    backgroundColor: 'white'
  },
  sujet: { fontWeight: '700', marginBottom: 4 },
  contenu: { color: '#333' },
  pied: { flexDirection: 'row', justifyContent: 'space-between', marginTop: 6 },
  meta: { fontSize: 12, color: '#666' },
});
