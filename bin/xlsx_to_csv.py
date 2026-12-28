#!/usr/bin/env python3
"""Excel bazasidagi АСОСИЙ varag'ini CSV ga o'tkazadi (faqat standart kutubxona).

Faqat bitta varaq va A-V ustunlar o'qiladi, boshqa varaqlarga tegilmaydi.
Natijada shaxsiy ma'lumot bor, shuning uchun uni storage/ ichiga yozing (gitga tushmaydi):

    python3 -I bin/xlsx_to_csv.py baza.xlsx storage/contracts.csv
"""
import csv
import os
import re
import sys
import xml.etree.ElementTree as ET
import zipfile

SHEET = 'АСОСИЙ'
COLUMNS = [chr(code) for code in range(ord('A'), ord('V') + 1)]
MAIN = '{http://schemas.openxmlformats.org/spreadsheetml/2006/main}'
REL_ID = '{http://schemas.openxmlformats.org/officeDocument/2006/relationships}id'


def sheet_path(book):
    for sheet in ET.fromstring(book.read('xl/workbook.xml')).iter(MAIN + 'sheet'):
        if sheet.get('name', '').strip() == SHEET:
            for rel in ET.fromstring(book.read('xl/_rels/workbook.xml.rels')):
                if rel.get('Id') == sheet.get(REL_ID):
                    return 'xl/' + rel.get('Target').lstrip('/').removeprefix('xl/')
    sys.exit(f"{SHEET} varag'i topilmadi.")


def main():
    if len(sys.argv) != 3:
        sys.exit(__doc__)
    with zipfile.ZipFile(sys.argv[1]) as book:
        # Fonetik izohlar (rPh) matnga qo'shilmasligi uchun faqat t va r/t olinadi
        shared = [
            ''.join(t.text or '' for t in item.findall(MAIN + 't') + item.findall(f'{MAIN}r/{MAIN}t'))
            for item in ET.fromstring(book.read('xl/sharedStrings.xml')).findall(MAIN + 'si')
        ]
        count = 0
        fd = os.open(sys.argv[2], os.O_WRONLY | os.O_CREAT | os.O_TRUNC, 0o600)
        with os.fdopen(fd, 'w', encoding='utf-8', newline='') as out:
            writer = csv.writer(out)
            writer.writerow(['row'] + COLUMNS)
            for row in ET.fromstring(book.read(sheet_path(book))).iter(MAIN + 'row'):
                number = int(row.get('r'))
                if number < 4:
                    continue
                cells = dict.fromkeys(COLUMNS, '')
                for cell in row.findall(MAIN + 'c'):
                    column = re.match(r'[A-Z]+', cell.get('r')).group()
                    value = cell.find(MAIN + 'v')
                    if column not in cells or cell.get('t') == 'e':
                        continue
                    if cell.get('t') == 'inlineStr':
                        text = ''.join(t.text or '' for t in cell.iter(MAIN + 't'))
                    elif value is None or value.text is None:
                        continue
                    else:
                        text = shared[int(value.text)] if cell.get('t') == 's' else value.text
                    cells[column] = re.sub(r'\s+', ' ', text).strip()
                # Ism ham, pasport ham bo'lmagan qator shartnoma emas (formuladan qolgan bo'sh qatorlar)
                if cells['C'] or cells['E']:
                    writer.writerow([number] + list(cells.values()))
                    count += 1
    print(f'{count} ta qator yozildi: {sys.argv[2]}')


if __name__ == '__main__':
    main()
