import axios from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';

// ⚠️ Mets l'IP de ton PC qui exécute "php artisan serve"
export const URL_BASE_API = 'http://192.168.88.37:8000';

const clientApi = axios.create({
  baseURL: `${URL_BASE_API}/api`,
  timeout: 15000,
});

clientApi.interceptors.request.use(async (config) => {
  const jeton = await AsyncStorage.getItem('jeton_acces');
  if (jeton) config.headers.Authorization = `Bearer ${jeton}`;
  return config;
});

export default clientApi;
//  Adresse IPv4. . . . . . . . . . . . . .: 192.168.88.37