import java.nio.file.*;
public class LibraryTest {
    static void check(boolean ok){if(!ok)throw new AssertionError();}
    public static void main(String[] args)throws Exception{Path dir=Files.createTempDirectory("library-test");Path db=dir.resolve("books.tsv");try{Library lib=new Library(db);var book=lib.add("Redes de computadores","Autor exemplo");check(lib.list().size()==1);lib.loan(book.id(),true);lib=new Library(db);check(lib.list().get(0).loaned());try{lib.loan(book.id(),true);throw new AssertionError();}catch(IllegalStateException expected){}lib.loan(book.id(),false);check(!new Library(db).list().get(0).loaned());try{lib.add(" ","A");throw new AssertionError();}catch(IllegalArgumentException expected){}System.out.println("Library: all assertions passed");}finally{Files.deleteIfExists(db);Files.deleteIfExists(dir);}}
}
