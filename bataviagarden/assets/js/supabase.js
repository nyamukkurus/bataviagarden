const SUPABASE_URL = "SUPABASE_URL";
const SUPABASE_ANON_KEY = "SUPABASE_ANON_KEY";

const isSupabaseConfigured = !SUPABASE_URL.includes("SUPABASE_URL") &&
    !SUPABASE_ANON_KEY.includes("SUPABASE_ANON_KEY");

window.supabaseClient = null;

if (isSupabaseConfigured && window.supabase?.createClient) {
    window.supabaseClient = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
} else {
    console.warn("Konfigurasi Supabase belum diisi pada assets/js/supabase.js.");
}
