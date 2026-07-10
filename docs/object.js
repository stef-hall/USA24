import { Client } from '@replit/object-storage';
const client = new Client();
const { ok, value, error } = client.list();
if (!ok) {
    // ... handle error ...
}

console.log(value);