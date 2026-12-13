// Esconde o console extra no Windows em builds de produção.
#![cfg_attr(not(debug_assertions), windows_subsystem = "windows")]

fn main() {
    ark_desktop_lib::run()
}
